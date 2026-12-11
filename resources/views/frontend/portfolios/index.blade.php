@extends('layouts.public')

@section('content')
<section class="bg-slate-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold">Portofolio & Studi Kasus</h1>
        <p class="mt-2 text-slate-300">Karya terbaik yang telah kami selesaikan bersama mitra klien.</p>
    </div>
</section>

<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Filter Kategori -->
    <div class="flex flex-wrap gap-2 mb-8">
        <a href="{{ route('portfolios.index') }}" class="px-4 py-2 rounded-full text-sm font-medium {{ !request('kategori') ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">Semua</a>
        @foreach($categories as $cat)
            <a href="{{ route('portfolios.index', ['kategori' => $cat->slug]) }}" class="px-4 py-2 rounded-full text-sm font-medium {{ request('kategori') === $cat->slug ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">{{ $cat->name }}</a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($portfolios as $item)
            <a href="{{ route('portfolios.show', $item->slug) }}" class="group block rounded-xl overflow-hidden border border-slate-100 shadow-sm">
                <img src="{{ asset('storage/'.$item->cover_image) }}" alt="{{ $item->title }}" loading="lazy" class="h-52 w-full object-cover group-hover:scale-105 transition">
                <div class="p-5">
                    <span class="text-xs font-semibold text-indigo-600">{{ $item->category->name ?? '' }}</span>
                    <h2 class="mt-1 font-bold text-slate-900">{{ $item->title }}</h2>
                    <p class="text-xs text-slate-500 mt-1">{{ $item->client_name }} {{ $item->project_date ? '• '.$item->project_date->format('Y') : '' }}</p>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-8">{{ $portfolios->links() }}</div>
</section>
@endsection