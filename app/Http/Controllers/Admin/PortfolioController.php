<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Mews\Purifier\Facades\Purifier;

class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        $portfolios = Portfolio::with('category')
            ->when($request->search, fn($q, $s) =>$q->where('title', 'like', "%{$s}\%")->orWhere('client_name', 'like', "\%{$s}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create()
    {
        $categories = PortfolioCategory::orderBy('name')->get();
        return view('admin.portfolios.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated =$request->validate([
            'category_id' => 'required|exists:portfolio_categories,id',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:portfolios,slug',
            'client_name' => 'nullable|string|max:255',
            'project_date' => 'nullable|date',
            'cover_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'required|string',
            'project_url' => 'nullable|url|max:255',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['slug'] ?? $validated['title']);
        $validated['description'] = Purifier::clean($validated['description']);
        $validated['cover_image'] = ImageService::uploadAndConvert($request->file('cover_image'), 'portfolios/covers', 1400);
        $validated['is_featured'] =$request->boolean('is_featured');
        $validated['is_active'] =$request->boolean('is_active');

        $galleries = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as$file) {
                $galleries[] = ImageService::uploadAndConvert($file, 'portfolios/galleries', 1400);
            }
        }
        $validated['gallery_images'] =$galleries;

        Portfolio::create($validated);
        return redirect()->route('admin.portfolios.index')->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function edit(Portfolio $portfolio)
    {
        $categories = PortfolioCategory::orderBy('name')->get();
        return view('admin.portfolios.form', compact('portfolio', 'categories'));
    }

    public function update(Request $request, Portfolio$portfolio)
    {
        $validated =$request->validate([
            'category_id' => 'required|exists:portfolio_categories,id',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:portfolios,slug,' . $portfolio->id,
            'client_name' => 'nullable|string|max:255',
            'project_date' => 'nullable|date',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'required|string',
            'project_url' => 'nullable|url|max:255',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['slug'] ?? $validated['title']);
        $validated['description'] = Purifier::clean($validated['description']);
        $validated['is_featured'] =$request->boolean('is_featured');
        $validated['is_active'] =$request->boolean('is_active');

        if ($request->hasFile('cover_image')) {
            ImageService::delete($portfolio->cover_image);
            $validated['cover_image'] = ImageService::uploadAndConvert($request->file('cover_image'), 'portfolios/covers', 1400);
        }

        $galleries =$portfolio->gallery_images ?? [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as$file) {
                $galleries[] = ImageService::uploadAndConvert($file, 'portfolios/galleries', 1400);
            }
        }
        $validated['gallery_images'] =$galleries;

        $portfolio->update($validated);
        return redirect()->route('admin.portfolios.index')->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio)
    {
        ImageService::delete($portfolio->cover_image);
        foreach ($portfolio->gallery_images ?? [] as $img) {
            ImageService::delete($img);
        }
        $portfolio->delete();
        return back()->with('success', 'Portofolio berhasil dihapus.');
    }
}