@extends('layouts.admin')

@section('title', isset($team) ? 'Edit Anggota Tim' : 'Tambah Anggota Tim')
@section('header', isset($team) ? 'Edit Anggota Tim' : 'Tambah Anggota Tim')

@section('content')
<form action="{{ isset($team) ? route('admin.teams.update', $team) : route('admin.teams.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 max-w-2xl space-y-4">
    @csrf
    @if(isset($team)) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
        <input type="text" name="name" value="{{ old('name', $team->name ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan *</label>
        <input type="text" name="position" value="{{ old('position', $team->position ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Foto Profil</label>
        @if(isset($team) && $team->photo)
            <img src="{{ asset('storage/'.$team->photo) }}" class="h-20 w-20 rounded-full mb-2 object-cover">
        @endif
        <input type="file" name="photo" class="text-sm text-gray-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Bio Singkat</label>
        <textarea name="bio" rows="3" class="w-full rounded-lg border-gray-300 text-sm">{{ old('bio', $team->bio ?? '') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">URL LinkedIn / Sosmed</label>
        <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $team->linkedin_url ?? '') }}" placeholder="https://linkedin.com/in/..." class="w-full rounded-lg border-gray-300 text-sm">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $team->sort_order ?? 0) }}" class="w-full rounded-lg border-gray-300 text-sm">
        </div>
        <div class="pt-5">
            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $team->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600">
                Aktifkan
            </label>
        </div>
    </div>

    <div class="pt-4 flex gap-3">
        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Simpan</button>
        <a href="{{ route('admin.teams.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg">Batal</a>
    </div>
</form>
@endsection