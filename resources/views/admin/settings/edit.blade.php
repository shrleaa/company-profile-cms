@extends('layouts.admin')

@section('title', 'Profil & Pengaturan Perusahaan')
@section('header', 'Profil & Pengaturan Perusahaan')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    <!-- Identitas Dasar -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 space-y-4">
        <h2 class="font-semibold text-gray-800 border-b pb-2">Identitas Perusahaan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Perusahaan *</label>
                <input type="text" name="company_name" value="{{ old('company_name', $setting->company_name) }}" required class="w-full rounded-lg border-gray-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tagline</label>
                <input type="text" name="tagline" value="{{ old('tagline', $setting->tagline) }}" class="w-full rounded-lg border-gray-300 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Logo Utama</label>
                @if($setting->logo)
                    <img src="{{ asset('storage/'.$setting->logo) }}" class="h-10 mb-2 object-contain">
                @endif
                <input type="file" name="logo" class="text-xs text-gray-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Logo Putih (Footer)</label>
                @if($setting->logo_footer)
                    <img src="{{ asset('storage/'.$setting->logo_footer) }}" class="h-10 mb-2 bg-slate-800 p-1 rounded object-contain">
                @endif
                <input type="file" name="logo_footer" class="text-xs text-gray-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Favicon</label>
                @if($setting->favicon)
                    <img src="{{ asset('storage/'.$setting->favicon) }}" class="h-8 w-8 mb-2 object-contain">
                @endif
                <input type="file" name="favicon" class="text-xs text-gray-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tentang Kami Singkat (Beranda)</label>
            <textarea name="about_short" rows="2" class="w-full rounded-lg border-gray-300 text-sm">{{ old('about_short', $setting->about_short) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tentang Kami Lengkap</label>
            <textarea name="about_full" rows="4" class="w-full rounded-lg border-gray-300 text-sm">{{ old('about_full', $setting->about_full) }}</textarea>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Visi</label>
                <textarea name="vision" rows="2" class="w-full rounded-lg border-gray-300 text-sm">{{ old('vision', $setting->vision) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Misi</label>
                <textarea name="mission" rows="2" class="w-full rounded-lg border-gray-300 text-sm">{{ old('mission', $setting->mission) }}</textarea>
            </div>
        </div>
    </div>

    <!-- Kontak & Lokasi -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 space-y-4">
        <h2 class="font-semibold text-gray-800 border-b pb-2">Kontak & Lokasi</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Resmi</label>
                <input type="email" name="email" value="{{ old('email', $setting->email) }}" class="w-full rounded-lg border-gray-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $setting->phone) }}" class="w-full rounded-lg border-gray-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No. WhatsApp (Awali 62)</label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp', $setting->whatsapp) }}" placeholder="628123456789" class="w-full rounded-lg border-gray-300 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
            <textarea name="address" rows="2" class="w-full rounded-lg border-gray-300 text-sm">{{ old('address', $setting->address) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Link / Kode Embed Google Maps</label>
            <textarea name="maps_embed" rows="2" class="w-full rounded-lg border-gray-300 text-sm">{{ old('maps_embed', $setting->maps_embed) }}</textarea>
        </div>
    </div>

    <!-- Statistik & Media Sosial -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 space-y-4">
        <h2 class="font-semibold text-gray-800 border-b pb-2">Statistik Angka & Media Sosial</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Pengalaman</label>
                <input type="number" name="stats[years_experience]" value="{{ old('stats.years_experience', $setting->stats['years_experience'] ?? 0) }}" class="w-full rounded-lg border-gray-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Total Proyek Selesai</label>
                <input type="number" name="stats[total_projects]" value="{{ old('stats.total_projects', $setting->stats['total_projects'] ?? 0) }}" class="w-full rounded-lg border-gray-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Total Klien Puas</label>
                <input type="number" name="stats[total_clients]" value="{{ old('stats.total_clients', $setting->stats['total_clients'] ?? 0) }}" class="w-full rounded-lg border-gray-300 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
            @foreach(['instagram', 'linkedin', 'facebook', 'youtube', 'tiktok'] as $soc)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1 capitalize">{{ $soc }}</label>
                    <input type="url" name="social_links[{{ $soc }}]" value="{{ old("social_links.$soc", $setting->social_links[$soc] ?? '') }}" placeholder="https://..." class="w-full rounded-lg border-gray-300 text-sm">
                </div>
            @endforeach
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg text-sm">
            Simpan Pengaturan Perusahaan
        </button>
    </div>
</form>
@endsection