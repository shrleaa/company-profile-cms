@extends('layouts.admin')

@section('title', isset($portfolio) ? 'Edit Portofolio' : 'Tambah Portofolio')
@section('header', isset($portfolio) ? 'Edit Portofolio' : 'Tambah Portofolio Baru')

@section('content')
<form action="{{ isset($portfolio) ? route('admin.portfolios.update', $portfolio) : route('admin.portfolios.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 max-w-4xl space-y-4">
    @csrf
    @if(isset($portfolio)) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Judul Proyek *</label>
            <input type="text" name="title" value="{{ old('title', $portfolio->title ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori *</label>
            <select name="category_id" required class="w-full rounded-lg border-gray-300 text-sm">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $portfolio->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Klien</label>
            <input type="text" name="client_name" value="{{ old('client_name', $portfolio->client_name ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
            <input type="date" name="project_date" value="{{ old('project_date', isset($portfolio->project_date) ? $portfolio->project_date->format('Y-m-d') : '') }}" class="w-full rounded-lg border-gray-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">URL Proyek (Live)</label>
            <input type="url" name="project_url" value="{{ old('project_url', $portfolio->project_url ?? '') }}" placeholder="https://..." class="w-full rounded-lg border-gray-300 text-sm">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Utama (Cover) {{ isset($portfolio) ? '' : '*' }}</label>
            @if(isset($portfolio) && $portfolio->cover_image)
                <img src="{{ asset('storage/'.$portfolio->cover_image) }}" class="h-24 mb-2 rounded object-cover">
            @endif
            <input type="file" name="cover_image" {{ isset($portfolio) ? '' : 'required' }} class="text-sm text-gray-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Galeri Tambahan (Bisa pilih banyak foto)</label>
            <input type="file" name="gallery_images[]" multiple class="text-sm text-gray-500">
            @if(isset($portfolio) && !empty($portfolio->gallery_images))
                <div class="flex gap-2 mt-2 flex-wrap">
                    @foreach($portfolio->gallery_images as $gImg)
                        <img src="{{ asset('storage/'.$gImg) }}" class="h-12 w-12 object-cover rounded border">
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Proyek (Tantangan & Solusi) *</label>
        <textarea id="editor" name="description" rows="8" class="w-full rounded-lg border-gray-300 text-sm">{{ old('description', $portfolio->description ?? '') }}</textarea>
    </div>

    <div class="flex gap-6 pt-2">
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $portfolio->is_featured ?? false) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600">
            Tampilkan di Beranda (Unggulan)
        </label>
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $portfolio->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600">
            Aktifkan Portofolio
        </label>
    </div>

    <div class="pt-4 flex gap-3">
        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Simpan Portofolio</button>
        <a href="{{ route('admin.portfolios.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg">Batal</a>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>ClassicEditor.create(document.querySelector('#editor')).catch(e => console.error(e));</script>
@endpush