@extends('layouts.admin')

@section('title', 'Kategori Portofolio')
@section('header', 'Kategori Portofolio')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Tambah Kategori -->
    <form action="{{ route('admin.portfolio-categories.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 h-fit space-y-4">
        @csrf
        <h2 class="font-semibold text-gray-800 border-b pb-2">Tambah Kategori Baru</h2>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori *</label>
            <input type="text" name="name" required class="w-full rounded-lg border-gray-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Slug (Opsional)</label>
            <input type="text" name="slug" class="w-full rounded-lg border-gray-300 text-sm">
        </div>
        <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Simpan Kategori</button>
    </form>

    <!-- Tabel Kategori -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase border-b">
                <tr>
                    <th class="py-3 px-4">Nama Kategori</th>
                    <th class="py-3 px-4">Slug</th>
                    <th class="py-3 px-4">Jumlah Proyek</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($categories as $cat)
                    <tr>
                        <td class="py-3 px-4 font-medium text-gray-900">{{ $cat->name }}</td>
                        <td class="py-3 px-4 text-xs text-gray-500">{{ $cat->slug }}</td>
                        <td class="py-3 px-4">{{ $cat->portfolios_count }}</td>
                        <td class="py-3 px-4 text-right">
                            <form action="{{ route('admin.portfolio-categories.destroy', $cat) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-8 text-center text-gray-400">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t">{{ $categories->links() }}</div>
    </div>
</div>
@endsection