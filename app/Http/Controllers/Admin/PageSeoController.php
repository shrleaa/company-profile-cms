<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSeo;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PageSeoController extends Controller
{
    public function index()
    {
        $seos = PageSeo::all();
        return view('admin.seo.index', compact('seos'));
    }

    public function update(Request $request, PageSeo $pageSeo)
    {
        $validated = $request->validate([
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'og_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('og_image')) {
            ImageService::delete($pageSeo->og_image);
            $validated['og_image'] = ImageService::uploadAndConvert($request->file('og_image'), 'seo', 1200);
        }

        $pageSeo->update($validated);
        Cache::forget("page_seo_{$pageSeo->page_key}"); // Auto-flush cache

        return back()->with('success', "SEO halaman {$pageSeo->page_key} berhasil diperbarui.");
    }
}