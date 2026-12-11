@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Ringkasan')

@section('content')
<!-- Welcome Banner & Quick Actions -->
<div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white rounded-3xl p-6 sm:p-8 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-6 shadow-lg">
    <div>
        <span class="text-xs font-bold uppercase tracking-widest text-indigo-300">Workspace CMS</span>
        <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight">Halo, {{ auth()->user()->name }}!</h2>
        <p class="mt-1 text-sm text-slate-300">Pantau performa konten website dan kelola pesan calon klien dari satu tempat.</p>
    </div>
    <div class="flex flex-wrap gap-3">
        @if(Route::has('admin.posts.create'))
            <a href="{{ route('admin.posts.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-xl shadow-md transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tulis Artikel</span>
            </a>
        @endif
        @if(Route::has('admin.portfolios.create'))
            <a href="{{ route('admin.portfolios.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/10 hover:bg-white/20 border border-white/15 text-white text-sm font-semibold rounded-xl transition">
                <i data-lucide="folder-plus" class="w-4 h-4"></i>
                <span>Tambah Portofolio</span>
            </a>
        @endif
    </div>
</div>

<!-- 5 Kartu Statistik dengan Ikon -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    @php
        $cards = [
            ['label' => 'Total Layanan', 'val' => $stats['services'], 'icon' => 'layers', 'color' => 'text-indigo-600 bg-indigo-50 dark:bg-indigo-500/15'],
            ['label' => 'Total Portofolio', 'val' => $stats['portfolios'], 'icon' => 'briefcase', 'color' => 'text-violet-600 bg-violet-50 dark:bg-violet-500/15'],
            ['label' => 'Artikel Terbit', 'val' => $stats['published_posts'], 'icon' => 'file-text', 'color' => 'text-emerald-600 bg-emerald-50 dark:bg-emerald-500/15'],
            ['label' => 'Total Klien', 'val' => $stats['clients'], 'icon' => 'building-2', 'color' => 'text-sky-600 bg-sky-50 dark:bg-sky-500/15'],
            ['label' => 'Pesan Belum Dibaca', 'val' => $stats['unread_messages'], 'icon' => 'mail-warning', 'color' => 'text-amber-600 bg-amber-50 dark:bg-amber-500/15'],
        ];
    @endphp
    @foreach($cards as $c)
        <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl shadow-xs border border-slate-200/70 dark:border-slate-800 flex items-center justify-between hover:-translate-y-0.5 transition">
            <div>
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">{{ $c['label'] }}</p>
                <p class="mt-1.5 text-2xl font-extrabold text-slate-900 dark:text-white">{{ $c['val'] }}</p>
            </div>
            <div class="w-11 h-11 rounded-2xl {{ $c['color'] }} flex items-center justify-center">
                <i data-lucide="{{ $c['icon'] }}" class="w-5 h-5"></i>
            </div>
        </div>
    @endforeach
</div>

<!-- Grid Bawah: Grafik Distribusi Konten & 5 Pesan Terbaru -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Grafik Interaktif Chart.js -->
    <div class="lg:col-span-4 bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-xs border border-slate-200/70 dark:border-slate-800 flex flex-col justify-between">
        <div>
            <h3 class="font-bold text-slate-900 dark:text-white">Komposisi Konten</h3>
            <p class="text-xs text-slate-500 mt-0.5">Perbandingan item aktif di website</p>
        </div>
        <div class="my-6 relative h-56 flex items-center justify-center">
            <canvas id="contentChart"></canvas>
        </div>
        <div class="text-xs text-slate-400 text-center">Diperbarui otomatis secara real-time</div>
    </div>

    <!-- Tabel 5 Pesan Terbaru -->
    <div class="lg:col-span-8 bg-white dark:bg-slate-900 rounded-2xl shadow-xs border border-slate-200/70 dark:border-slate-800 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 dark:text-white">5 Pesan Kontak Terbaru</h3>
            @if(Route::has('admin.messages.index'))
                <a href="{{ route('admin.messages.index') }}" class="text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:underline">Kelola Semua →</a>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 text-xs uppercase border-b border-slate-100 dark:border-slate-800">
                        <th class="py-3 px-6">Pengirim</th>
                        <th class="py-3 px-6">Subjek</th>
                        <th class="py-3 px-6">Waktu</th>
                        <th class="py-3 px-6">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($latestMessages as $msg)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition">
                            <td class="py-3.5 px-6">
                                <div class="font-semibold text-slate-900 dark:text-white">{{ $msg->name }}</div>
                                <div class="text-xs text-slate-500">{{ $msg->email }}</div>
                            </td>
                            <td class="py-3.5 px-6 text-slate-700 dark:text-slate-300">{{ $msg->subject ?? '-' }}</td>
                            <td class="py-3.5 px-6 text-xs text-slate-500">{{ $msg->created_at->diffForHumans() }}</td>
                            <td class="py-3.5 px-6">
                                @if($msg->is_read)
                                    <span class="px-2.5 py-1 text-xs rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400">Dibaca</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs rounded-full bg-amber-100 text-amber-800 font-semibold">Baru</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-slate-400 text-sm">Belum ada pesan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('contentChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Layanan', 'Portofolio', 'Artikel Terbit', 'Klien'],
                datasets: [{
                    data: [
                        {{ $stats['services'] }},
                        {{ $stats['portfolios'] }},
                        {{ $stats['published_posts'] }},
                        {{ $stats['clients'] }}
                    ],
                    backgroundColor: ['#4f46e5', '#7c3aed', '#10b981', '#0ea5e9'],
                    borderWidth: 0,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, padding: 14, font: { size: 11 } } }
                }
            }
        });
    }
</script>
@endpush