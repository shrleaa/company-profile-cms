<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostCategoryController extends Controller
{
    public function index()
    {
        $categories = PostCategory::withCount('posts')->latest()->paginate(10);
        return view('admin.post-categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:post_categories,name',
            'slug' => 'nullable|string|max:100|unique:post_categories,slug',
        ]);
        $validated['slug'] = Str::slug($validated['slug'] ?: $validated['name']);
        PostCategory::create($validated);
        return back()->with('success', 'Kategori artikel berhasil ditambahkan.');
    }

    public function update(Request $request, PostCategory $postCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:post_categories,name,' . $postCategory->id,
            'slug' => 'nullable|string|max:100|unique:post_categories,slug,' . $postCategory->id,
        ]);
        $validated['slug'] = Str::slug($validated['slug'] ?: $validated['name']);
        $postCategory->update($validated);
        return back()->with('success', 'Kategori artikel berhasil diperbarui.');
    }

    public function destroy(PostCategory $postCategory)
    {
        $postCategory->delete();
        return back()->with('success', 'Kategori artikel berhasil dihapus.');
    }
}