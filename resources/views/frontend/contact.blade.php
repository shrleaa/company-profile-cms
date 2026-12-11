@extends('layouts.public')

@section('content')
<section class="bg-slate-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold">Hubungi Kami</h1>
        <p class="mt-2 text-slate-300">Kami siap membantu menjawab pertanyaan dan mendiskusikan kebutuhan proyek Anda.</p>
    </div>
</section>

<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12">
    <div class="space-y-6">
        <h2 class="text-2xl font-bold text-slate-900">Informasi Kantor</h2>
        <div class="space-y-3 text-sm text-slate-600">
            <p><strong>Alamat:</strong><br>{{ $setting->address ?? '-' }}</p>
            <p><strong>Telepon:</strong> {{ $setting->phone ?? '-' }}</p>
            <p><strong>WhatsApp:</strong> {{ $setting->whatsapp ?? '-' }}</p>
            <p><strong>Email Resmi:</strong> {{ $setting->email ?? '-' }}</p>
        </div>

        @if(!empty($setting->maps_embed))
            <div class="rounded-xl overflow-hidden border border-slate-200 aspect-video">
                {!! $setting->maps_embed !!}
            </div>
        @endif
    </div>

    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
        <h2 class="text-xl font-bold text-slate-900 mb-4">Kirim Pesan / Permintaan Penawaran</h2>

        @if(session('success'))
            <div class="mb-4 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">{{ session('success') }}</div>
        @endif

        <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
            @csrf
            <!-- Honeypot Trap Anti-Spam (Tersembunyi dari manusia, diisi bot) -->
            <div class="hidden" aria-hidden="true">
                <input type="text" name="website_hp" tabindex="-1" autocomplete="off">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email *</label>
                    <input type="email" name="email" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">No. WhatsApp</label>
                    <input type="text" name="phone" class="w-full rounded-lg border-slate-300 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Subjek</label>
                <input type="text" name="subject" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pesan / Detail Kebutuhan *</label>
                <textarea name="message" rows="4" required class="w-full rounded-lg border-slate-300 text-sm"></textarea>
            </div>
            <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-sm transition">
                Kirim Pesan Sekarang
            </button>
        </form>
    </div>
</section>
@endsection