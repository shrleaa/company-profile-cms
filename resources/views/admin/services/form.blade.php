@extends('layouts.admin')

@section('title', isset($service) ? 'Edit Layanan' : 'Tambah Layanan')
@section('header', isset($service) ? 'Edit Layanan' : 'Tambah Layanan Baru')

@section('content')
<form action="{{ isset($service) ? route('admin.services.update', $service) : route('admin.services.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 max-w-4xl space-y-4">
    @csrf
    @if(isset($service)) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Layanan *</label>
            <input type="text" name="title" value="{{ old('title', $service->title ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Slug URL (Kosongkan untuk otomatis)</label>
            <input type="text" name="slug" value="{{ old('slug', $service->slug ?? '') }}" placeholder="pengembangan-web" class="w-full rounded-lg border-gray-300 text-sm">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Ikon Layanan (JPG/PNG/WEBP/SVG)</label>
            @if(isset($service) && $service->icon)
                <img src="{{ asset('storage/'.$service->icon) }}" class="h-12 mb-2 object-contain">
            @endif
            <input type="file" name="icon" class="text-sm text-gray-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Thumbnail Utama</label>
            @if(isset($service) && $service->thumbnail)
                <img src="{{ asset('storage/'.$service->thumbnail) }}" class="h-20 mb-2 rounded object-cover">
            @endif
            <input type="file" name="thumbnail" class="text-sm text-gray-500">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
        <textarea name="short_description" rows="2" class="w-full rounded-lg border-gray-300 text-sm">{{ old('short_description', $service->short_description ?? '') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Konten Lengkap *</label>
        <textarea id="editor" name="content" rows="8" class="w-full rounded-lg border-gray-300 text-sm">{{ old('content', $service->content ?? '') }}</textarea>
    </div>

    <div class="border-t pt-4 space-y-4">
        <h3 class="text-sm font-semibold text-gray-800">Pengaturan SEO Layanan</h3>
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Meta Title</label>
            <input type="text" name="meta_title" value="{{ old('meta_title', $service->meta_title ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Meta Description</label>
            <textarea name="meta_description" rows="2" class="w-full rounded-lg border-gray-300 text-sm">{{ old('meta_description', $service->meta_description ?? '') }}</textarea>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" class="w-full rounded-lg border-gray-300 text-sm">
        </div>
        <div class="pt-5">
            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600">
                Aktifkan Layanan
            </label>
        </div>
    </div>

    <div class="pt-4 flex gap-3">
        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Simpan Layanan</button>
        <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg">Batal</a>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    ClassicEditor.create(document.querySelector('#editor')).catch(error => console.error(error));
</script>
@endpush