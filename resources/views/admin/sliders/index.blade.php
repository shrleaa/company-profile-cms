@extends('layouts.admin')

@section('title', 'Kelola Hero Slider')
@section('header', 'Kelola Hero Slider')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul slider..." class="rounded-lg border-gray-300 text-sm">
            <button type="submit" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm">Cari</button>
        </form>
        <a href="{{ route('admin.sliders.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">
            + Tambah Slider
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase border-b">
                <tr>
                    <th class="py-3 px-4">Gambar</th>
                    <th class="py-3 px-4">Judul & Sub-judul</th>
                    <th class="py-3 px-4">Urutan</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($sliders as $slider)
                    <tr>
                        <td class="py-3 px-4">
                            <img src="{{ asset('storage/'.$slider->image) }}" class="h-12 w-24 object-cover rounded">
                        </td>
                        <td class="py-3 px-4">
                            <div class="font-medium text-gray-900">{{ $slider->title }}</div>
                            <div class="text-xs text-gray-500">{{ Str::limit($slider->subtitle, 60) }}</div>
                        </td>
                        <td class="py-3 px-4">{{ $slider->sort_order }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-1 text-xs rounded-full {{ $slider->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $slider->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right space-x-2">
                            <a href="{{ route('admin.sliders.edit', $slider) }}" class="text-indigo-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('admin.sliders.destroy', $slider) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus slider ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-gray-400">Belum ada data slider.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t">{{ $sliders->links() }}</div>
</div>
@endsection