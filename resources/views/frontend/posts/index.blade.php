@extends('layouts.public')

@section('content')
<section class="bg-slate-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold">Berita & Artikel</h1>
        <p class="mt-2 text-slate-300">Wawasan terbaru seputar industri, teknologi, dan perkembangan perusahaan.</p>
    </div>
</section>

<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row justify-between gap-4 mb-8">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('posts.index') }}" class="px-4 py-2 rounded-full text-sm font-medium {{ !request('kategori') ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700' }}">Semua</a>
            @foreach($categories as $cat)
                <a href="{{ route('posts.index', ['kategori' => $cat->slug]) }}" class="px-4 py-2 rounded-full text-sm font-medium {{ request('kategori') === $cat->slug ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $cat->name }} ({{ $cat->posts_count }})</a>
            @endforeach
        </div>
        <form method="GET" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul artikel..." class="rounded-lg border-slate-300 text-sm">
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm">Cari</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($posts as $post)
            <article class="rounded-xl overflow-hidden border border-slate-100 shadow-sm flex flex-col">
                @if($post->thumbnail)
                    <img src="{{ asset('storage/'.$post->thumbnail) }}" alt="{{ $post->title }}" loading="lazy" class="h-48 w-full object-cover">
                @endif
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-semibold text-indigo-600">{{ $post->category->name ?? '' }}</span>
                        <h2 class="mt-1 font-bold text-slate-900"><a href="{{ route('posts.show', $post->slug) }}" class="hover:text-indigo-600">{{ $post->title }}</a></h2>
                        <p class="mt-2 text-xs text-slate-600">{{ Str::limit($post->excerpt, 110) }}</p>
                    </div>
                    <div class="mt-4 text-xs text-slate-400">Oleh {{ $post->author->name ?? 'Admin' }} • {{ optional($post->published_at)->format('d M Y') }}</div>
                </div>
            </article>
        @empty
            <p class="col-span-3 text-center text-slate-400 py-12">Artikel tidak ditemukan.</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $posts->links() }}</div>
</section>
@endsection