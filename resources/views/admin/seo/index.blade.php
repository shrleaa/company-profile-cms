@extends('layouts.admin')

@section('title', 'Pengaturan SEO Halaman Statis')
@section('header', 'Pengaturan SEO Halaman Statis')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach($seos as $seo)
        <form action="{{ route('admin.seo.update', $seo) }}" method="POST" enctype="multipart/form-data"
              class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 space-y-4">
            @csrf
            @method('PUT')

            <div class="flex items-center justify-between border-b pb-2">
                <h3 class="font-semibold text-gray-800 uppercase text-sm">Halaman: <span class="text-indigo-600">{{ $seo->page_key }}</span></h3>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Meta Title</label>
                <input type="text" name="meta_title" value="{{ $seo->meta_title }}" class="w-full rounded-lg border-gray-300 text-sm">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Meta Description</label>
                <textarea name="meta_description" rows="2" class="w-full rounded-lg border-gray-300 text-sm">{{ $seo->meta_description }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Open Graph (OG) Image</label>
                @if($seo->og_image)
                    <img src="{{ asset('storage/'.$seo->og_image) }}" class="h-16 mb-2 rounded object-cover">
                @endif
                <input type="file" name="og_image" class="text-xs text-gray-500">
            </div>

            <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-medium rounded-lg">
                Update SEO {{ strtoupper($seo->page_key) }}
            </button>
        </form>
    @endforeach
</div>
@endsection