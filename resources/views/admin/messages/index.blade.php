@extends('layouts.admin')

@section('title', 'Pesan Masuk & Leads')
@section('header', 'Manajemen Pesan Masuk')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pengirim / subjek..." class="rounded-lg border-gray-300 text-sm">
            <button type="submit" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm">Cari</button>
        </form>
        <a href="{{ route('admin.messages.export') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg">
            Export CSV ↓
        </a>
    </div>

    <div class="divide-y divide-gray-100">
        @forelse($messages as $msg)
            <div class="p-5 {{ $msg->is_read ? 'bg-white' : 'bg-amber-50/40' }}">
                <div class="flex flex-wrap justify-between items-start gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-gray-900">{{ $msg->name }}</span>
                            <span class="text-xs text-gray-500">({{ $msg->email }} {{ $msg->phone ? '• WA: '.$msg->phone : '' }})</span>
                            @if(!$msg->is_read)
                                <span class="px-2 py-0.5 text-[11px] bg-amber-100 text-amber-800 rounded-full font-semibold">Baru</span>
                            @endif
                        </div>
                        <div class="text-sm font-semibold text-indigo-700 mt-1">Subjek: {{ $msg->subject ?? '-' }}</div>
                        <p class="mt-2 text-sm text-gray-700 whitespace-pre-line">{{ $msg->message }}</p>
                        <div class="mt-1 text-xs text-gray-400">Diterima {{ $msg->created_at->format('d M Y H:i') }}</div>
                    </div>

                    <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-red-600 hover:underline font-medium">Hapus</button>
                    </form>
                </div>

                <!-- Catatan Internal Admin & Tandai Dibaca -->
                <form action="{{ route('admin.messages.update', $msg) }}" method="POST" class="mt-4 pt-3 border-t border-gray-100 flex flex-wrap items-center gap-3">
                    @csrf @method('PUT')
                    <input type="hidden" name="is_read" value="1">
                    <input type="text" name="admin_notes" value="{{ $msg->admin_notes }}" placeholder="Tambahkan catatan internal admin..." class="flex-1 min-w-[240px] rounded-lg border-gray-300 text-xs">
                    <button type="submit" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-medium rounded-lg">
                        {{ $msg->is_read ? 'Simpan Catatan' : 'Tandai Dibaca & Simpan' }}
                    </button>
                </form>
            </div>
        @empty
            <div class="py-12 text-center text-gray-400 text-sm">Belum ada pesan masuk.</div>
        @endforelse
    </div>
    <div class="p-4 border-t">{{ $messages->links() }}</div>
</div>
@endsection