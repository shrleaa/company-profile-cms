@extends('layouts.public')

@section('content')
<section class="bg-slate-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold">Tentang Kami</h1>
        <p class="mt-2 text-slate-300">{{ $setting->tagline ?? '' }}</p>
    </div>
</section>

<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
    <div class="prose max-w-none text-slate-700">
        <h2 class="text-2xl font-bold text-slate-900 mb-4">Profil Perusahaan</h2>
        {!! $setting->about_full ?? '' !!}
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-indigo-50 p-8 rounded-2xl">
            <h3 class="text-xl font-bold text-indigo-900 mb-3">Visi Kami</h3>
            <p class="text-slate-700">{{ $setting->vision ?? '-' }}</p>
        </div>
        <div class="bg-slate-50 p-8 rounded-2xl border border-slate-100">
            <h3 class="text-xl font-bold text-slate-900 mb-3">Misi Kami</h3>
            <p class="text-slate-700">{{ $setting->mission ?? '-' }}</p>
        </div>
    </div>

    @if($teams->count())
        <div>
            <h2 class="text-2xl font-bold text-slate-900 mb-8 text-center">Tim & Manajemen</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($teams as $member)
                    <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5 text-center">
                        <img src="{{ $member->photo ? asset('storage/'.$member->photo) : 'https://ui-avatars.com/api/?name='.urlencode($member->name) }}" loading="lazy" class="h-24 w-24 rounded-full mx-auto object-cover mb-4">
                        <h3 class="font-bold text-slate-900">{{ $member->name }}</h3>
                        <p class="text-xs text-indigo-600 font-medium">{{ $member->position }}</p>
                        @if($member->bio)
                            <p class="mt-2 text-xs text-slate-500">{{ $member->bio }}</p>
                        @endif
                        @if($member->linkedin_url)
                            <a href="{{ $member->linkedin_url }}" target="_blank" rel="noopener" class="mt-3 inline-block text-xs text-slate-600 hover:text-indigo-600 underline">LinkedIn ↗</a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection