@extends('layouts.public')

@section('meta_title', $post->meta_title ?? $post->title)
@section('meta_description', $post->meta_description ?? $post->excerpt)

@section('content')
<article class="py-16 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <a href="{{ route('posts.index') }}" class="text-sm text-indigo-600 hover:underline">← Kembali ke Artikel</a>
    <div class="mt-4 text-xs font-semibold text-indigo-600">{{ $post->category->name ?? '' }}</div>
    <h1 class="mt-1 text-3xl sm:text-4xl font-bold text-slate-900">{{ $post->title }}</h1>
    <div class="mt-2 text-xs text-slate-500">Ditulis oleh {{ $post->author->name ?? 'Admin' }} • {{ optional($post->published_at)->format('d F Y') }}</div>

    @if($post->thumbnail)
        <img src="{{ asset('storage/'.$post->thumbnail) }}" alt="{{ $post->title }}" class="mt-6 w-full max-h-96 object-cover rounded-2xl">
    @endif

    <div class="mt-8 prose max-w-none text-slate-700 leading-relaxed">
        {!! $post->content !!}
    </div>

    <!-- Tombol Bagikan (PRD 3.5) -->
    @php $shareUrl = urlencode(url()->current()); $shareTitle = urlencode($post->title); @endphp
    <div class="mt-10 pt-6 border-t flex flex-wrap items-center gap-3 text-xs font-semibold">
        <span class="text-slate-500">Bagikan artikel:</span>
        <a href="https://api.whatsapp.com/send?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener" class="px-3 py-1.5 bg-emerald-500 text-white rounded">WhatsApp</a>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" class="px-3 py-1.5 bg-blue-700 text-white rounded">LinkedIn</a>
        <a href="https://twitter.com/intent/tweet?text={{ $shareTitle }}&url={{ $shareUrl }}" target="_blank" rel="noopener" class="px-3 py-1.5 bg-slate-900 text-white rounded">X / Twitter</a>
    </div>

    @if($relatedPosts->count())
        <div class="mt-14 pt-8 border-t">
            <h2 class="text-xl font-bold text-slate-900 mb-6">Artikel Terkait</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedPosts as $rel)
                    <a href="{{ route('posts.show', $rel->slug) }}" class="block p-4 rounded-xl border border-slate-100 hover:shadow-sm">
                        <h3 class="font-bold text-sm text-slate-900">{{ $rel->title }}</h3>
                        <p class="mt-1 text-xs text-slate-500">{{ optional($rel->published_at)->format('d M Y') }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</article>
@endsection