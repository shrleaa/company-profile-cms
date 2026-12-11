@extends('layouts.admin')

@section('title', isset($post) ? 'Edit Artikel' : 'Tulis Artikel')
@section('header', isset($post) ? 'Edit Artikel' : 'Tulis Artikel Baru')

@section('content')
<form action="{{ isset($post) ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 max-w-4xl space-y-4">
    @csrf
    @if(isset($post)) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Judul Artikel *</label>
            <input type="text" name="title" value="{{ old('title', $post->title ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori *</label>
            <select name="category_id" required class="w-full rounded-lg border-gray-300 text-sm">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $post->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Sampul</label>
            @if(isset($post) && $post->thumbnail)
                <img src="{{ asset('storage/'.$post->thumbnail) }}" class="h-16 mb-2 rounded object-cover">
            @endif
            <input type="file" name="thumbnail" class="text-xs text-gray-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status Publikasi *</label>
            <select name="status" class="w-full rounded-lg border-gray-300 text-sm">
                <option value="draft" {{ old('status', $post->status ?? 'draft') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ old('status', $post->status ?? '') === 'published' ? 'selected' : '' }}>Published (Terbit)</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Publikasi</label>
            <input type="datetime-local" name="published_at" value="{{ old('published_at', isset($post->published_at) ? $post->published_at->format('Y-m-d\TH:i') : '') }}" class="w-full rounded-lg border-gray-300 text-sm">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Ringkasan Singkat (Excerpt)</label>
        <textarea name="excerpt" rows="2" class="w-full rounded-lg border-gray-300 text-sm">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Isi Konten Artikel *</label>
        <textarea id="editor" name="content" rows="10" class="w-full rounded-lg border-gray-300 text-sm">{{ old('content', $post->content ?? '') }}</textarea>
    </div>

    <div class="border-t pt-4 space-y-3">
        <h3 class="text-sm font-semibold text-gray-800">Pengaturan SEO Artikel</h3>
        <input type="text" name="meta_title" value="{{ old('meta_title', $post->meta_title ?? '') }}" placeholder="Meta Title" class="w-full rounded-lg border-gray-300 text-sm">
        <textarea name="meta_description" rows="2" placeholder="Meta Description" class="w-full rounded-lg border-gray-300 text-sm">{{ old('meta_description', $post->meta_description ?? '') }}</textarea>
    </div>

    <div class="pt-4 flex gap-3">
        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Simpan Artikel</button>
        <a href="{{ route('admin.posts.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg">Batal</a>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>ClassicEditor.create(document.querySelector('#editor')).catch(e => console.error(e));</script>
@endpush