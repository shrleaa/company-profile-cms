@extends('layouts.public')

@section('meta_title', $service->meta_title ?? $service->title)
@section('meta_description', $service->meta_description ?? $service->short_description)

@section('content')
<section class="py-16 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <a href="{{ route('services.index') }}" class="text-sm text-indigo-600 hover:underline">← Kembali ke Daftar Layanan</a>
    <h1 class="mt-4 text-3xl sm:text-4xl font-bold text-slate-900">{{ $service->title }}</h1>

    @if($service->thumbnail)
        <img src="{{ asset('storage/'.$service->thumbnail) }}" alt="{{ $service->title }}" class="mt-6 w-full max-h-96 object-cover rounded-2xl">
    @endif

    <div class="mt-8 prose max-w-none text-slate-700 leading-relaxed">
        {!! $service->content !!}
    </div>

    <div class="mt-12 p-8 bg-indigo-50 rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-slate-900">Tertarik dengan layanan {{ $service->title }}?</h3>
            <p class="text-sm text-slate-600">Konsultasikan kebutuhan Anda dengan tim kami.</p>
        </div>
        <a href="{{ route('contact') }}" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg">Konsultasi Layanan Ini</a>
    </div>
</section>
@endsection