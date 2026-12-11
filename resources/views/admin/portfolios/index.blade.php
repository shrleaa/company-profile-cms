@extends('layouts.admin')

@section('title', 'Kelola Portofolio')
@section('header', 'Kelola Portofolio & Studi Kasus')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari proyek atau klien..." class="rounded-lg border-gray-300 text-sm">
            <button type="submit" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm">Cari</button>
        </form>
        <div class="flex gap-2">
            <a href="{{ route('admin.portfolio-categories.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg">
                Kelola Kategori
            </a>
            <a href="{{ route('admin.portfolios.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">
                + Tambah Portofolio
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase border-b">
                <tr>
                    <th class="py-3 px-4">Cover</th>
                    <th class="py-3 px-4">Judul Proyek & Klien</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4">Unggulan</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($portfolios as $item)
                    <tr>
                        <td class="py-3 px-4"><img src="{{ asset('storage/'.$item->cover_image) }}" class="h-12 w-20 object-cover rounded"></td>
                        <td class="py-3 px-4">
                            <div class="font-medium text-gray-900">{{ $item->title }}</div>
                            <div class="text-xs text-gray-500">Klien: {{ $item->client_name ?? '-' }}</div>
                        </td>
                        <td class="py-3 px-4 text-xs">{{ $item->category->name ?? '-' }}</td>
                        <td class="py-3 px-4 text-xs">{{ $item->is_featured ? '★ Unggulan' : '-' }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-1 text-xs rounded-full {{ $item->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right space-x-2">
                            <a href="{{ route('admin.portfolios.edit', $item) }}" class="text-indigo-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('admin.portfolios.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus portofolio ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-gray-400">Belum ada data portofolio.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t">{{ $portfolios->links() }}</div>
</div>
@endsection