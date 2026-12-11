@extends('layouts.admin')

@section('title', 'Kelola Klien')
@section('header', 'Kelola Klien & Mitra')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama klien..." class="rounded-lg border-gray-300 text-sm">
            <button type="submit" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm">Cari</button>
        </form>
        <a href="{{ route('admin.clients.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">
            + Tambah Klien
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase border-b">
                <tr>
                    <th class="py-3 px-4">Logo</th>
                    <th class="py-3 px-4">Nama Perusahaan</th>
                    <th class="py-3 px-4">Website</th>
                    <th class="py-3 px-4">Urutan</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($clients as $client)
                    <tr>
                        <td class="py-3 px-4"><img src="{{ asset('storage/'.$client->logo) }}" class="h-10 object-contain"></td>
                        <td class="py-3 px-4 font-medium text-gray-900">{{ $client->name }}</td>
                        <td class="py-3 px-4 text-xs text-indigo-600">{{ $client->website_url ?? '-' }}</td>
                        <td class="py-3 px-4">{{ $client->sort_order }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-1 text-xs rounded-full {{ $client->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $client->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right space-x-2">
                            <a href="{{ route('admin.clients.edit', $client) }}" class="text-indigo-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus klien ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-gray-400">Belum ada data klien.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t">{{ $clients->links() }}</div>
</div>
@endsection