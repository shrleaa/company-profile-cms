@extends('layouts.admin')

@section('title', isset($testimonial) ? 'Edit Testimoni' : 'Tambah Testimoni')
@section('header', isset($testimonial) ? 'Edit Testimoni' : 'Tambah Testimoni Baru')

@section('content')
<form action="{{ isset($testimonial) ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 max-w-2xl space-y-4">
    @csrf
    @if(isset($testimonial)) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pemberi Testimoni *</label>
            <input type="text" name="client_name" value="{{ old('client_name', $testimonial->client_name ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan / Perusahaan</label>
            <input type="text" name="client_position" value="{{ old('client_position', $testimonial->client_position ?? '') }}" placeholder="CEO PT Maju Jaya" class="w-full rounded-lg border-gray-300 text-sm">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Foto Profil</label>
            @if(isset($testimonial) && $testimonial->avatar)
                <img src="{{ asset('storage/'.$testimonial->avatar) }}" class="h-14 w-14 rounded-full mb-2 object-cover">
            @endif
            <input type="file" name="avatar" class="text-sm text-gray-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Rating (1 - 5) *</label>
            <select name="rating" class="w-full rounded-lg border-gray-300 text-sm">
                @for($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" {{ old('rating', $testimonial->rating ?? 5) == $i ? 'selected' : '' }}>{{ $i }} Bintang</option>
                @endfor
            </select>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Isi Testimoni *</label>
        <textarea name="content" rows="4" required class="w-full rounded-lg border-gray-300 text-sm">{{ old('content', $testimonial->content ?? '') }}</textarea>
    </div>

    <div>
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $testimonial->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600">
            Aktifkan Testimoni
        </label>
    </div>

    <div class="pt-4 flex gap-3">
        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Simpan</button>
        <a href="{{ route('admin.testimonials.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg">Batal</a>
    </div>
</form>
@endsection