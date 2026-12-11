@extends('layouts.public')

@section('content')
<section class="bg-slate-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold">Layanan & Produk</h1>
        <p class="mt-2 text-slate-300">Solusi profesional yang dirancang khusus untuk kebutuhan bisnis Anda.</p>
    </div>
</section>

<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($services as $service)
            <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden flex flex-col justify-between">
                <div>
                    @if($service->thumbnail)
                        <img src="{{ asset('storage/'.$service->thumbnail) }}" alt="{{ $service->title }}" loading="lazy" class="h-48 w-full object-cover">
                    @endif
                    <div class="p-6">
                        <h2 class="text-xl font-bold text-slate-900">{{ $service->title }}</h2>
                        <p class="mt-2 text-sm text-slate-600">{{ $service->short_description }}</p>
                    </div>
                </div>
                <div class="px-6 pb-6">
                    <a href="{{ route('services.show', $service->slug) }}" class="inline-block text-sm font-semibold text-indigo-600 hover:underline">Pelajari Selengkapnya →</a>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection