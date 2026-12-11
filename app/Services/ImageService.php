<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageService
{
    public static function uploadAndConvert(UploadedFile $file, string $folder, int $maxWidth = 1600): string
    {
        $ext = strtolower($file->getClientOriginalExtension());

        // Jika SVG atau ekstensi PHP GD belum aktif, simpan file asli secara aman
        if ($ext === 'svg' || !extension_loaded('gd')) {
            $rawName = Str::uuid() . '.' . $ext;
            $rawPath = trim($folder, '/') . '/' . $rawName;
            Storage::disk('public')->putFileAs($folder, $file, $rawName);
            return $rawPath;
        }

        $filename = Str::uuid() . '.webp';
        $path = trim($folder, '/') . '/' . $filename;

        $manager = new ImageManager(new Driver());
        $image = $manager->read($file->getRealPath());

        if ($image->width() > $maxWidth) {
            $image->scale(width: $maxWidth);
        }

        $encoded = $image->toWebp(82);
        Storage::disk('public')->put($path, (string) $encoded);

        return $path;
    }

    public static function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}