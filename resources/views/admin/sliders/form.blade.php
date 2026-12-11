@extends('layouts.admin')

@section('title', isset($slider) ? 'Edit Slider' : 'Tambah Slider')
@section('header', isset($slider) ? 'Edit Hero Slider' : 'Tambah Hero Slider')

@section('content')
<form action="{{ isset($slider) ? route('admin.sliders.update', $slider) : route('admin.sliders.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 max-w-2xl space-y-4">
    @csrf
    @if(isset($slider)) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Utama *</label>
        <input type="text" name="title" value="{{ old('title', $slider->title ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Sub-judul</label>
        <input type="text" name="subtitle" value="{{ old('subtitle', $slider->subtitle ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Banner (JPG/PNG/WEBP, Maks 2MB) {{ isset($slider) ? '' : '*' }}</label>
        @if(isset($slider) && $slider->image)
            <img src="{{ asset('storage/'.$slider->image) }}" class="h-32 mb-2 rounded object-cover">
        @endif
        <input type="file" name="image" {{ isset($slider) ? '' : 'required' }} class="text-sm text-gray-500">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Teks Tombol CTA</label>
            <input type="text" name="cta_text" value="{{ old('cta_text', $slider->cta_text ?? '') }}" placeholder="Hubungi Kami" class="w-full rounded-lg border-gray-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">URL Tujuan CTA</label>
            <input type="text" name="cta_url" value="{{ old('cta_url', $slider->cta_url ?? '') }}" placeholder="/kontak" class="w-full rounded-lg border-gray-300 text-sm">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $slider->sort_order ?? 0) }}" class="w-full rounded-lg border-gray-300 text-sm">
        </div>
        <div class="pt-5">
            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $slider->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600">
                Aktifkan Slider
            </label>
        </div>
    </div>

    <div class="pt-4 flex gap-3">
        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Simpan</button>
        <a href="{{ route('admin.sliders.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg">Batal</a>
    </div>
</form>
@endsection