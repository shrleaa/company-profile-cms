@extends('layouts.public')

@section('content')
<!-- 1. Interactive Hero Slideshow dengan Mesh Gradient & Glass Badge -->
<section class="relative bg-slate-950 text-white overflow-hidden"
         x-data="{
            active: 0,
            total: {{ max($sliders->count(), 1) }},
            next() { this.active = (this.active + 1) % this.total },
            prev() { this.active = (this.active - 1 + this.total) % this.total }
         }"
         x-init="if(total > 1) setInterval(() => next(), 6500)">

    <!-- Ambient Glow Decoration -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-indigo-600/30 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[30rem] h-[30rem] bg-violet-600/20 rounded-full blur-3xl pointer-events-none"></div>

    @if($sliders->count())
        <div class="relative min-h-[600px] sm:min-h-[660px] flex items-center">
            @foreach($sliders as $index => $slide)
                <div x-show="active === {{ $index }}"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 scale-105"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-500"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute inset-0">
                    <img src="{{ asset('storage/'.$slide->image) }}" alt="{{ $slide->title }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/95 via-slate-950/80 to-slate-950/30"></div>
                </div>
            @endforeach

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 w-full">
                @foreach($sliders as $index => $slide)
                    <div x-show="active === {{ $index }}"
                         x-transition:enter="transition ease-out duration-500 delay-150"
                         x-transition:enter-start="opacity-0 translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="max-w-3xl">
                        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-white/15 text-indigo-300 text-xs font-semibold mb-6 backdrop-blur-md">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            {{ $setting->company_name ?? 'Mitra Solusi Bisnis' }}
                        </span>
                        <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight leading-[1.1] text-white">
                            {{ $slide->title }}
                        </h1>
                        @if($slide->subtitle)
                            <p class="mt-5 text-base sm:text-xl text-slate-300 max-w-2xl leading-relaxed">
                                {{ $slide->subtitle }}
                            </p>
                        @endif
                        <div class="mt-9 flex flex-wrap items-center gap-4">
                            <a href="{{ $slide->cta_url ?? route('contact') }}"
                               class="inline-flex items-center gap-2.5 px-7 py-4 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-2xl shadow-xl shadow-indigo-600/30 transition-all hover:-translate-y-0.5">
                                <span>{{ $slide->cta_text ?? 'Mulai Konsultasi' }}</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                            <a href="{{ route('portfolios.index') }}"
                               class="inline-flex items-center gap-2 px-6 py-4 bg-white/10 hover:bg-white/20 border border-white/15 backdrop-blur-md text-white font-semibold rounded-2xl transition">
                                Eksplorasi Karya
                            </a>
                        </div>
                    </div>
                @endforeach

                @if($sliders->count() > 1)
                    <div class="mt-14 flex items-center justify-between border-t border-white/10 pt-6">
                        <div class="flex items-center gap-2">
                            @foreach($sliders as $index => $slide)
                                <button @click="active = {{ $index }}"
                                        class="h-2 rounded-full transition-all duration-300"
                                        :class="active === {{ $index }} ? 'w-10 bg-indigo-500' : 'w-2.5 bg-white/30 hover:bg-white/60'"></button>
                            @endforeach
                        </div>
                        <div class="flex items-center gap-2">
                            <button @click="prev()" class="p-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/10 transition">
                                <i data-lucide="chevron-left" class="w-5 h-5"></i>
                            </button>
                            <button @click="next()" class="p-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/10 transition">
                                <i data-lucide="chevron-right" class="w-5 h-5"></i>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @else
        <!-- Default Hero Interaktif jika Slider belum diisi -->
        <div class="relative py-28 sm:py-32 bg-grid-pattern">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-indigo-500/20 border border-indigo-400/30 text-indigo-300 text-xs font-semibold mb-6">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Inovasi & Solusi Bisnis Terpercaya
                    </span>
                    <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight leading-[1.1]">
                        {{ $setting->company_name ?? 'Transformasi Digital untuk Bisnis Modern' }}
                    </h1>
                    <p class="mt-5 text-lg text-slate-300 max-w-2xl leading-relaxed">
                        {{ $setting->tagline ?? 'Kami merancang strategi, teknologi, dan produk digital berdampak tinggi untuk mempercepat pertumbuhan perusahaan Anda.' }}
                    </p>
                    <div class="mt-9 flex flex-wrap gap-4">
                        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-7 py-4 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-2xl shadow-xl shadow-indigo-600/30 transition hover:-translate-y-0.5">
                            <span>Mulai Konsultasi Gratis</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                        <a href="{{ route('services.index') }}" class="px-7 py-4 bg-white/10 hover:bg-white/15 border border-white/15 text-white font-semibold rounded-2xl transition">
                            Lihat Layanan
                        </a>
                    </div>
                </div>
                <!-- Floating Interactive Preview Card -->
                <div class="lg:col-span-5 hidden lg:block">
                    <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-3xl p-7 shadow-2xl space-y-5">
                        <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                            <span class="text-xs font-bold uppercase tracking-wider text-indigo-400">Highlight Performa</span>
                            <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-400 text-xs font-semibold">● Terverifikasi</span>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-4 rounded-2xl bg-slate-950 border border-slate-800">
                                <div class="text-2xl font-extrabold text-white">{{ $setting->stats['total_projects'] ?? 50 }}+</div>
                                <div class="text-xs text-slate-400 mt-1">Proyek Sukses</div>
                            </div>
                            <div class="p-4 rounded-2xl bg-slate-950 border border-slate-800">
                                <div class="text-2xl font-extrabold text-indigo-400">{{ $setting->stats['total_clients'] ?? 30 }}+</div>
                                <div class="text-xs text-slate-400 mt-1">Mitra Klien</div>
                            </div>
                        </div>
                        <div class="p-4 rounded-2xl bg-gradient-to-r from-indigo-600/20 to-violet-600/20 border border-indigo-500/30 flex items-center justify-between">
                            <div>
                                <div class="text-sm font-bold text-white">Siap Kolaborasi?</div>
                                <div class="text-xs text-slate-300">Respon cepat tim ahli kami</div>
                            </div>
                            <a href="{{ route('contact') }}" class="p-2.5 rounded-xl bg-indigo-600 text-white hover:bg-indigo-500 transition">
                                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</section>

<!-- 2 & 3. Bento Grid: Tentang Kami & Statistik -->
<section class="py-20 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            <div data-aos="fade-up" class="lg:col-span-7 bg-slate-50 border border-slate-200/80 rounded-3xl p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden">
                <div class="absolute right-0 bottom-0 w-48 h-48 bg-indigo-100/60 rounded-tl-full pointer-events-none"></div>
                <div class="relative z-10">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold uppercase tracking-wider">
                        Tentang Perusahaan
                    </span>
                    <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                        {{ $setting->company_name ?? 'Membangun Solusi Masa Depan' }}
                    </h2>
                    <p class="mt-4 text-slate-600 leading-relaxed text-base">
                        {{ $setting->about_short ?? 'Kami berdedikasi menghadirkan layanan profesional dengan standar kualitas tinggi, inovasi berkelanjutan, dan berorientasi pada hasil nyata bagi setiap mitra bisnis.' }}
                    </p>
                </div>
                <div class="relative z-10 mt-8 pt-6 border-t border-slate-200/80">
                    <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-indigo-600 font-bold text-sm hover:gap-3 transition-all">
                        <span>Kenali Visi, Misi & Tim Kami</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <div data-aos="fade-up" data-aos-delay="100" class="lg:col-span-5 grid grid-cols-2 gap-4">
                <div class="col-span-2 bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-800 text-white rounded-3xl p-8 flex flex-col justify-between shadow-xl shadow-indigo-600/20">
                    <div class="w-12 h-12 rounded-2xl bg-white/15 backdrop-blur flex items-center justify-center">
                        <i data-lucide="award" class="w-6 h-6"></i>
                    </div>
                    <div class="mt-6">
                        <div class="text-4xl sm:text-5xl font-extrabold tracking-tight">{{ $setting->stats['years_experience'] ?? 5 }}+ Tahun</div>
                        <p class="mt-1.5 text-indigo-100 text-sm font-medium">Pengalaman menghadirkan solusi terukur & terpercaya</p>
                    </div>
                </div>

                <div class="bg-slate-900 text-white rounded-3xl p-6 flex flex-col justify-between hover:-translate-y-1 transition">
                    <i data-lucide="briefcase" class="w-5 h-5 text-indigo-400"></i>
                    <div class="mt-4">
                        <div class="text-3xl font-extrabold">{{ $setting->stats['total_projects'] ?? 50 }}+</div>
                        <div class="text-xs text-slate-400 mt-1 font-medium">Proyek Selesai</div>
                    </div>
                </div>

                <div class="bg-slate-50 border border-slate-200/80 rounded-3xl p-6 flex flex-col justify-between hover:-translate-y-1 transition">
                    <i data-lucide="users" class="w-5 h-5 text-indigo-600"></i>
                    <div class="mt-4">
                        <div class="text-3xl font-extrabold text-slate-900">{{ $setting->stats['total_clients'] ?? 30 }}+</div>
                        <div class="text-xs text-slate-500 mt-1 font-medium">Klien & Mitra Puas</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Interactive Services Explorer (Tab & Spotlight Preview) -->
<section class="py-20 bg-slate-950 text-white relative overflow-hidden" x-data="{ selectedService: 0 }">
    <div class="absolute inset-0 bg-grid-pattern opacity-15 pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12" data-aos="fade-up">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-indigo-400">Kapabilitas & Layanan</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight">Solusi Unggulan Kami</h2>
            </div>
            <a href="{{ route('services.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-indigo-400 hover:text-indigo-300">
                <span>Lihat Semua Layanan</span>
                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
            </a>
        </div>

        @if($services->count())
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Daftar Tab Interaktif Kiri -->
                <div class="lg:col-span-5 space-y-3">
                    @foreach($services as $idx => $service)
                        <button type="button"
                                @click="selectedService = {{ $idx }}"
                                :class="selectedService === {{ $idx }} ? 'bg-indigo-600 border-indigo-500 shadow-lg shadow-indigo-600/25' : 'bg-slate-900/80 border-slate-800 hover:border-slate-700'"
                                class="w-full text-left p-5 rounded-2xl border transition-all duration-200 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <span class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-extrabold"
                                      :class="selectedService === {{ $idx }} ? 'bg-white/20 text-white' : 'bg-slate-800 text-indigo-400'">
                                    0{{ $idx + 1 }}
                                </span>
                                <div>
                                    <h3 class="font-bold text-base text-white">{{ $service->title }}</h3>
                                    <p class="text-xs line-clamp-1 mt-0.5" :class="selectedService === {{ $idx }} ? 'text-indigo-100' : 'text-slate-400'">
                                        {{ $service->short_description }}
                                    </p>
                                </div>
                            </div>
                            <i data-lucide="chevron-right" class="w-5 h-5 shrink-0 transition-transform"
                               :class="selectedService === {{ $idx }} ? 'translate-x-1 text-white' : 'text-slate-500'"></i>
                        </button>
                    @endforeach
                </div>

                <!-- Panel Spotlight Detail Kanan -->
                <div class="lg:col-span-7 bg-slate-900 border border-slate-800 rounded-3xl p-8 sm:p-10 min-h-[340px] flex flex-col justify-between shadow-2xl">
                    @foreach($services as $idx => $service)
                        <div x-show="selectedService === {{ $idx }}"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="space-y-6">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-2xl bg-indigo-500/15 border border-indigo-500/30 flex items-center justify-center">
                                    @if($service->icon)
                                        <img src="{{ asset('storage/'.$service->icon) }}" alt="{{ $service->title }}" class="h-8 w-8 object-contain">
                                    @else
                                        <i data-lucide="sparkles" class="w-7 h-7 text-indigo-400"></i>
                                    @endif
                                </div>
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-indigo-400">Layanan Terpilih</span>
                                    <h3 class="text-2xl font-extrabold text-white">{{ $service->title }}</h3>
                                </div>
                            </div>

                            @if($service->thumbnail)
                                <img src="{{ asset('storage/'.$service->thumbnail) }}" alt="{{ $service->title }}" class="w-full h-52 object-cover rounded-2xl border border-slate-800">
                            @endif

                            <p class="text-slate-300 leading-relaxed text-sm sm:text-base">
                                {{ $service->short_description }}
                            </p>

                            <div class="pt-4 flex flex-wrap gap-3">
                                <a href="{{ route('services.show', $service->slug) }}"
                                   class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-xl transition">
                                    <span>Pelajari Selengkapnya</span>
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ route('contact') }}"
                                   class="inline-flex items-center gap-2 px-5 py-3 bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-semibold rounded-xl transition">
                                    Tanya Penawaran
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <!-- Showcase Preview Interaktif saat Layanan belum diisi di Admin -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach([
                    ['icon' => 'code-2', 'title' => 'Pengembangan Sistem & Web', 'desc' => 'Aplikasi web modern, cepat, dan aman yang disesuaikan dengan alur bisnis perusahaan Anda.'],
                    ['icon' => 'smartphone', 'title' => 'Solusi Aplikasi Mobile', 'desc' => 'Pengalaman pengguna responsif di perangkat Android & iOS untuk menjangkau pelanggan lebih luas.'],
                    ['icon' => 'bar-chart-3', 'title' => 'Konsultasi & Strategi Digital', 'desc' => 'Perencanaan arsitektur teknologi dan optimasi proses bisnis berbasis data akurat.']
                ] as $demo)
                    <div class="bg-slate-900/90 border border-slate-800 hover:border-indigo-500/50 p-7 rounded-3xl transition-all hover:-translate-y-1">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-500/15 text-indigo-400 flex items-center justify-center mb-5">
                            <i data-lucide="{{ $demo['icon'] }}" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-lg font-bold text-white">{{ $demo['title'] }}</h3>
                        <p class="mt-2.5 text-sm text-slate-400 leading-relaxed">{{ $demo['desc'] }}</p>
                        <a href="{{ route('contact') }}" class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold text-indigo-400 hover:text-indigo-300">
                            <span>Konsultasikan Sekarang</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- 5. Portofolio Terpilih dengan Interactive Overlay Card -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12" data-aos="fade-up">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-indigo-600">Studi Kasus</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Portofolio Terpilih</h2>
            </div>
            <a href="{{ route('portfolios.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-indigo-600 hover:text-indigo-800">
                <span>Eksplorasi Semua Proyek</span>
                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
            </a>
        </div>

        @if($portfolios->count())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                @foreach($portfolios as $idx => $item)
                    <a href="{{ route('portfolios.show', $item->slug) }}" data-aos="fade-up" data-aos-delay="{{ $idx * 80 }}"
                       class="group relative block h-80 rounded-3xl overflow-hidden bg-slate-900 shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-1.5">
                        <img src="{{ asset('storage/'.$item->cover_image) }}" alt="{{ $item->title }}" loading="lazy"
                             class="w-full h-full object-cover opacity-90 group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                        <span class="absolute top-4 left-4 px-3.5 py-1 rounded-full bg-white/90 backdrop-blur-md text-xs font-bold text-slate-900">
                            {{ $item->category->name ?? 'Proyek' }}
                        </span>
                        <div class="absolute bottom-0 inset-x-0 p-6 text-white">
                            <p class="text-xs text-indigo-300 font-medium">{{ $item->client_name ?? 'Klien Korporat' }}</p>
                            <div class="mt-1 flex items-center justify-between gap-2">
                                <h3 class="text-xl font-bold leading-snug">{{ $item->title }}</h3>
                                <span class="w-9 h-9 rounded-full bg-white/15 group-hover:bg-indigo-600 flex items-center justify-center shrink-0 transition">
                                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="rounded-3xl border-2 border-dashed border-slate-200 bg-slate-50/70 p-12 text-center">
                <div class="w-14 h-14 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="folder-kanban" class="w-7 h-7"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Belum Ada Portofolio Unggulan</h3>
                <p class="mt-1 text-sm text-slate-500 max-w-md mx-auto">Tambahkan studi kasus proyek melalui menu <strong>Portofolio</strong> di Admin Panel dan centang <em>Tampilkan di Beranda</em>.</p>
            </div>
        @endif
    </div>
</section>

<!-- 6. Artikel & Wawasan Terbaru -->
<section class="py-20 bg-[#FAFAFC] border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12" data-aos="fade-up">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-indigo-600">Publikasi</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Artikel & Wawasan Terbaru</h2>
            </div>
            <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-indigo-600 hover:text-indigo-800">
                <span>Baca Semua Artikel</span>
                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
            </a>
        </div>

        @if($posts->count())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                @foreach($posts as $idx => $post)
                    <article data-aos="fade-up" data-aos-delay="{{ $idx * 80 }}"
                             class="group rounded-3xl overflow-hidden bg-white border border-slate-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col">
                        @if($post->thumbnail)
                            <div class="h-48 overflow-hidden">
                                <img src="{{ asset('storage/'.$post->thumbnail) }}" alt="{{ $post->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                        @endif
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="px-2.5 py-1 rounded-md bg-indigo-50 text-indigo-600 text-[11px] font-bold uppercase">{{ $post->category->name ?? 'Artikel' }}</span>
                                <h3 class="mt-3 text-lg font-bold text-slate-900 leading-snug">
                                    <a href="{{ route('posts.show', $post->slug) }}" class="group-hover:text-indigo-600 transition-colors">{{ $post->title }}</a>
                                </h3>
                                <p class="mt-2.5 text-xs text-slate-600 leading-relaxed">{{ Str::limit($post->excerpt, 105) }}</p>
                            </div>
                            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                                <span>{{ $post->author->name ?? 'Admin' }}</span>
                                <span>{{ optional($post->published_at)->format('d M Y') }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-3xl border-2 border-dashed border-slate-200 bg-white p-12 text-center">
                <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="newspaper" class="w-7 h-7"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Belum Ada Artikel Terbit</h3>
                <p class="mt-1 text-sm text-slate-500 max-w-md mx-auto">Publikasikan berita atau wawasan pertama Anda lewat menu <strong>Artikel / Blog</strong> di Admin Panel.</p>
            </div>
        @endif
    </div>
</section>

<!-- 7. Logo Klien & Testimoni Carousel (Di Bawah Sebelum CTA) -->
@if($clients->count() || $testimonials->count())
<section class="py-20 bg-slate-900 text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        @if($clients->count())
            <div class="text-center" data-aos="fade-up">
                <p class="text-xs font-bold uppercase tracking-widest text-indigo-400 mb-8">Dipercaya Oleh Mitra & Perusahaan Terkemuka</p>
                <div class="flex flex-wrap justify-center items-center gap-8 sm:gap-12">
                    @foreach($clients as $client)
                        <div class="px-5 py-3 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 transition">
                            <img src="{{ asset('storage/'.$client->logo) }}" alt="{{ $client->name }}" loading="lazy" class="h-9 object-contain brightness-0 invert opacity-80 hover:opacity-100 transition">
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($testimonials->count())
            <div data-aos="fade-up" x-data="{
                scrollLeft() { this.$refs.slider.scrollBy({ left: -360, behavior: 'smooth' }) },
                scrollRight() { this.$refs.slider.scrollBy({ left: 360, behavior: 'smooth' }) }
            }">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-indigo-400">Kata Mereka</span>
                        <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight text-white">Testimoni Klien & Mitra</h2>
                    </div>

                    @if($testimonials->count() > 1)
                        <div class="flex items-center gap-2">
                            <button type="button" @click="scrollLeft()" aria-label="Geser Kiri"
                                    class="p-2.5 rounded-xl bg-slate-800 hover:bg-indigo-600 border border-slate-700 text-white transition">
                                <i data-lucide="chevron-left" class="w-5 h-5"></i>
                            </button>
                            <button type="button" @click="scrollRight()" aria-label="Geser Kanan"
                                    class="p-2.5 rounded-xl bg-slate-800 hover:bg-indigo-600 border border-slate-700 text-white transition">
                                <i data-lucide="chevron-right" class="w-5 h-5"></i>
                            </button>
                        </div>
                    @endif
                </div>

                <!-- Track Carousel yang Bisa Digeser Kanan & Kiri -->
                <div x-ref="slider"
                     class="flex gap-6 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-4 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">
                    @foreach($testimonials as $testi)
                        <div class="snap-start shrink-0 w-[85%] sm:w-[360px] bg-slate-800/80 backdrop-blur border border-slate-700/80 p-7 rounded-3xl flex flex-col justify-between hover:border-indigo-500/50 transition">
                            <div>
                                <div class="flex items-center gap-1 text-amber-400 text-sm mb-4">
                                    {{ str_repeat('★', $testi->rating) }}
                                </div>
                                <p class="text-sm text-slate-200 leading-relaxed">"{{ $testi->content }}"</p>
                            </div>
                            <div class="mt-6 pt-5 border-t border-slate-700/70 flex items-center gap-3.5">
                                <img src="{{ $testi->avatar ? asset('storage/'.$testi->avatar) : 'https://ui-avatars.com/api/?background=4f46e5&color=fff&name='.urlencode($testi->client_name) }}"
                                     loading="lazy" class="h-11 w-11 rounded-full object-cover ring-2 ring-indigo-500/40">
                                <div>
                                    <div class="text-sm font-bold text-white">{{ $testi->client_name }}</div>
                                    <div class="text-xs text-slate-400">{{ $testi->client_position }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endif

<!-- 8. CTA Banner -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20" data-aos="zoom-in">
    <div class="relative rounded-3xl bg-gradient-to-br from-indigo-600 via-indigo-700 to-slate-900 p-10 sm:p-16 text-center text-white overflow-hidden shadow-2xl shadow-indigo-900/20">
        <div class="absolute inset-0 bg-grid-pattern opacity-20 pointer-events-none"></div>
        <div class="relative z-10 max-w-2xl mx-auto">
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Siap Mengakselerasi Bisnis Anda?</h2>
            <p class="mt-4 text-indigo-100 text-sm sm:text-base leading-relaxed">Konsultasikan rencana dan kebutuhan proyek Anda bersama tim spesialis kami untuk mendapatkan solusi paling tepat.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-indigo-700 font-bold rounded-xl hover:bg-indigo-50 shadow-lg transition hover:-translate-y-0.5">
                    <span>Jadwalkan Diskusi</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection