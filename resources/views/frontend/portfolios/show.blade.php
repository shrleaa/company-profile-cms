@extends('layouts.public')

@section('meta_title', $portfolio->title)

@section('content')
<section class="py-16 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ activePhoto: null }">
    <a href="{{ route('portfolios.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-600 hover:underline">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Kembali ke Portofolio</span>
    </a>

    <div class="mt-5 flex flex-wrap items-center gap-3">
        <span class="px-3.5 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-full">{{ $portfolio->category->name ?? '' }}</span>
        @if($portfolio->project_date)
            <span class="text-xs text-slate-500 font-medium">Selesai: {{ $portfolio->project_date->format('F Y') }}</span>
        @endif
    </div>

    <h1 class="mt-3 text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight">{{ $portfolio->title }}</h1>
    <p class="mt-2 text-sm text-slate-600">Klien: <strong class="text-slate-900">{{ $portfolio->client_name ?? '-' }}</strong></p>

    <div class="mt-8 rounded-3xl overflow-hidden shadow-xl border border-slate-200/70">
        <img src="{{ asset('storage/'.$portfolio->cover_image) }}" alt="{{ $portfolio->title }}" class="w-full max-h-[520px] object-cover">
    </div>

    <div class="mt-10 prose max-w-none text-slate-700 leading-relaxed">
        {!! $portfolio->description !!}
    </div>

    @if($portfolio->project_url)
        <div class="mt-8">
            <a href="{{ $portfolio->project_url }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 px-6 py-3 bg-slate-900 hover:bg-indigo-600 text-white text-sm font-semibold rounded-xl transition">
                <span>Kunjungi Proyek Live</span>
                <i data-lucide="external-link" class="w-4 h-4"></i>
            </a>
        </div>
    @endif

    @if(!empty($portfolio->gallery_images))
        <div class="mt-14 pt-10 border-t border-slate-200">
            <h2 class="text-2xl font-extrabold text-slate-900 mb-6">Galeri Hasil Pekerjaan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
                @foreach($portfolio->gallery_images as $img)
                    <button type="button" @click="activePhoto = '{{ asset('storage/'.$img) }}'"
                            class="group relative rounded-2xl overflow-hidden border border-slate-200 focus:outline-none">
                        <img src="{{ asset('storage/'.$img) }}" loading="lazy" class="h-52 w-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute inset-0 bg-slate-950/0 group-hover:bg-slate-950/35 transition flex items-center justify-center">
                            <span class="opacity-0 group-hover:opacity-100 px-3 py-1.5 rounded-lg bg-white text-slate-900 text-xs font-bold shadow transition">Perbesar</span>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Lightbox Modal -->
    <div x-show="activePhoto" x-transition.opacity @click="activePhoto = null" @keydown.escape.window="activePhoto = null"
         class="fixed inset-0 z-50 bg-slate-950/90 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <button @click="activePhoto = null" class="absolute top-6 right-6 p-2.5 rounded-full bg-white/10 text-white hover:bg-white/20">
            <i data-lucide="x" class="w-6 h-6"></i>
        </button>
        <img :src="activePhoto" @click.stop class="max-h-[85vh] max-w-[92vw] rounded-2xl shadow-2xl object-contain">
    </div>
</section>
@endsection