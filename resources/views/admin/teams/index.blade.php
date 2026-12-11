@extends('layouts.admin')

@section('title', 'Kelola Tim')
@section('header', 'Kelola Tim & Manajemen')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / jabatan..." class="rounded-lg border-gray-300 text-sm">
            <button type="submit" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm">Cari</button>
        </form>
        <a href="{{ route('admin.teams.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">
            + Tambah Anggota Tim
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase border-b">
                <tr>
                    <th class="py-3 px-4">Foto</th>
                    <th class="py-3 px-4">Nama & Jabatan</th>
                    <th class="py-3 px-4">Urutan</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($teams as $team)
                    <tr>
                        <td class="py-3 px-4">
                            <img src="{{ $team->photo ? asset('storage/'.$team->photo) : 'https://ui-avatars.com/api/?name='.urlencode($team->name) }}" class="h-12 w-12 rounded-full object-cover">
                        </td>
                        <td class="py-3 px-4">
                            <div class="font-medium text-gray-900">{{ $team->name }}</div>
                            <div class="text-xs text-gray-500">{{ $team->position }}</div>
                        </td>
                        <td class="py-3 px-4">{{ $team->sort_order }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-1 text-xs rounded-full {{ $team->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $team->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right space-x-2">
                            <a href="{{ route('admin.teams.edit', $team) }}" class="text-indigo-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('admin.teams.destroy', $team) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus anggota tim ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-gray-400">Belum ada data tim.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t">{{ $teams->links() }}</div>
</div>
@endsection