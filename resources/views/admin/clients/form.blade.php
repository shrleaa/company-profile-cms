@extends('layouts.admin')

@section('title', isset($client) ? 'Edit Klien' : 'Tambah Klien')
@section('header', isset($client) ? 'Edit Klien' : 'Tambah Klien Baru')

@section('content')
<form action="{{ isset($client) ? route('admin.clients.update', $client) : route('admin.clients.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 max-w-xl space-y-4">
    @csrf
    @if(isset($client)) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Perusahaan Klien *</label>
        <input type="text" name="name" value="{{ old('name', $client->name ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Logo Klien {{ isset($client) ? '' : '*' }}</label>
        @if(isset($client) && $client->logo)
            <img src="{{ asset('storage/'.$client->logo) }}" class="h-12 mb-2 object-contain">
        @endif
        <input type="file" name="logo" {{ isset($client) ? '' : 'required' }} class="text-sm text-gray-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">URL Website Klien</label>
        <input type="url" name="website_url" value="{{ old('website_url', $client->website_url ?? '') }}" placeholder="https://..." class="w-full rounded-lg border-gray-300 text-sm">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $client->sort_order ?? 0) }}" class="w-full rounded-lg border-gray-300 text-sm">
        </div>
        <div class="pt-5">
            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $client->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600">
                Aktifkan
            </label>
        </div>
    </div>

    <div class="pt-4 flex gap-3">
        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Simpan</button>
        <a href="{{ route('admin.clients.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg">Batal</a>
    </div>
</form>
@endsection