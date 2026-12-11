<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Mews\Purifier\Facades\Purifier;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::when($request->search, fn($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->orderBy('sort_order')
            ->paginate(10)
            ->withQueryString();

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'short_description' => 'nullable|string',
            'content' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['slug'] ?: $validated['title']);
        $validated['content'] = Purifier::clean($validated['content']);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('icon')) {
            $validated['icon'] = ImageService::uploadAndConvert($request->file('icon'), 'services/icons', 400);
        }
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = ImageService::uploadAndConvert($request->file('thumbnail'), 'services/thumbnails', 1200);
        }

        Service::create($validated);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug,' . $service->id,
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'short_description' => 'nullable|string',
            'content' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['slug'] ?: $validated['title']);
        $validated['content'] = Purifier::clean($validated['content']);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('icon')) {
            ImageService::delete($service->icon);
            $validated['icon'] = ImageService::uploadAndConvert($request->file('icon'), 'services/icons', 400);
        }
        if ($request->hasFile('thumbnail')) {
            ImageService::delete($service->thumbnail);
            $validated['thumbnail'] = ImageService::uploadAndConvert($request->file('thumbnail'), 'services/thumbnails', 1200);
        }

        $service->update($validated);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        ImageService::delete($service->icon);
        ImageService::delete($service->thumbnail);
        $service->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }
}