@extends('layouts.admin')

@section('title', isset($user) ? 'Edit User' : 'Tambah User')
@section('header', isset($user) ? 'Edit Pengguna Admin' : 'Tambah Pengguna Admin Baru')

@section('content')
<form action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}"
      method="POST"
      class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 max-w-xl space-y-4">
    @csrf
    @if(isset($user)) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required class="w-full rounded-lg border-gray-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Role Akses *</label>
        <select name="role" class="w-full rounded-lg border-gray-300 text-sm">
            <option value="editor" {{ old('role', $user->role ?? 'editor') === 'editor' ? 'selected' : '' }}>Editor / Admin Konten</option>
            <option value="super_admin" {{ old('role', $user->role ?? '') === 'super_admin' ? 'selected' : '' }}>Super Admin (Akses Penuh)</option>
        </select>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password {{ isset($user) ? '(Kosongkan jika tetap)' : '*' }}</label>
            <input type="password" name="password" {{ isset($user) ? '' : 'required' }} class="w-full rounded-lg border-gray-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" {{ isset($user) ? '' : 'required' }} class="w-full rounded-lg border-gray-300 text-sm">
        </div>
    </div>

    <div>
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600">
            Akun Aktif
        </label>
    </div>

    <div class="pt-4 flex gap-3">
        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Simpan User</button>
        <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg">Batal</a>
    </div>
</form>
@endsection