@extends('layouts.admin')

@section('title', 'Kelola Layanan')
@section('header', 'Kelola Layanan & Produk')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama layanan..." class="rounded-lg border-gray-300 text-sm">
            <button type="submit" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm">Cari</button>
        </form>
        <a href="{{ route('admin.services.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">
            + Tambah Layanan
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase border-b">
                <tr>
                    <th class="py-3 px-4">Thumbnail</th>
                    <th class="py-3 px-4">Nama Layanan & Slug</th>
                    <th class="py-3 px-4">Urutan</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($services as $service)
                    <tr>
                        <td class="py-3 px-4">
                            @if($service->thumbnail)
                                <img src="{{ asset('storage/'.$service->thumbnail) }}" class="h-12 w-20 object-cover rounded">
                            @else
                                <span class="text-xs text-gray-400">Tanpa gambar</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <div class="font-medium text-gray-900">{{ $service->title }}</div>
                            <div class="text-xs text-gray-500">/layanan/{{ $service->slug }}</div>
                        </td>
                        <td class="py-3 px-4">{{ $service->sort_order }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-1 text-xs rounded-full {{ $service->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right space-x-2">
                            <a href="{{ route('admin.services.edit', $service) }}" class="text-indigo-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-gray-400">Belum ada data layanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t">{{ $services->links() }}</div>
</div>
@endsection