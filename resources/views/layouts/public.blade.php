<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('meta_title', $seo->meta_title ?? ($setting->company_name ?? 'Company Profile'))</title>
    <meta name="description" content="@yield('meta_description', $seo->meta_description ?? ($setting->about_short ?? ''))">

    <!-- Open Graph Tags -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('meta_title', $seo->meta_title ?? ($setting->company_name ?? ''))">
    <meta property="og:description" content="@yield('meta_description', $seo->meta_description ?? ($setting->about_short ?? ''))">
    @if(!empty($ogImage) || !empty($seo->og_image))
        <meta property="og:image" content="{{ asset('storage/' . ($ogImage ?? $seo->og_image)) }}">
    @endif

    @if(!empty($setting->favicon))
        <link rel="icon" href="{{ asset('storage/'.$setting->favicon) }}">
    @endif

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- AOS Scroll Animation -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-grid-pattern {
            background-image: radial-gradient(rgba(99, 102, 241, 0.14) 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-[#FAFAFC] text-slate-800 antialiased flex flex-col min-h-screen selection:bg-indigo-600 selection:text-white"
      x-data="{ mobileMenu: false, scrolled: false }"
      @scroll.window="scrolled = (window.pageYOffset > 24)">

    <!-- Floating Glass Header -->
    <header class="fixed top-0 inset-x-0 z-50 transition-all duration-300"
            :class="scrolled ? 'py-2.5 px-3 sm:px-6' : 'py-0 px-0'">
        <nav class="mx-auto transition-all duration-300"
             :class="scrolled
                ? 'max-w-6xl bg-white/85 backdrop-blur-xl shadow-lg shadow-slate-900/5 border border-slate-200/70 rounded-2xl px-5 h-16 flex items-center justify-between'
                : 'max-w-7xl bg-white/95 backdrop-blur-md border-b border-slate-100 px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between'">

            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                @if(!empty($setting->logo))
                    <img src="{{ asset('storage/'.$setting->logo) }}" alt="{{ $setting->company_name }}" class="h-9 object-contain transition group-hover:scale-105">
                @else
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 flex items-center justify-center text-white font-display font-extrabold text-lg shadow-md shadow-indigo-500/25">
                        {{ substr($setting->company_name ?? 'C', 0, 1) }}
                    </div>
                    <span class="font-display text-lg font-extrabold tracking-tight text-slate-900">{{ $setting->company_name ?? 'Company' }}</span>
                @endif
            </a>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center gap-1 bg-slate-100/80 p-1 rounded-xl text-sm font-medium">
                @php
                    $navItems = [
                        ['route' => 'home', 'pattern' => 'home', 'label' => 'Beranda'],
                        ['route' => 'about', 'pattern' => 'about', 'label' => 'Tentang Kami'],
                        ['route' => 'services.index', 'pattern' => 'services.*', 'label' => 'Layanan'],
                        ['route' => 'portfolios.index', 'pattern' => 'portfolios.*', 'label' => 'Portofolio'],
                        ['route' => 'posts.index', 'pattern' => 'posts.*', 'label' => 'Artikel'],
                    ];
                @endphp
                @foreach($navItems as $nav)
                    <a href="{{ route($nav['route']) }}"
                       class="px-4 py-1.5 rounded-lg transition-all duration-200 {{ request()->routeIs($nav['pattern']) ? 'bg-white text-indigo-600 font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                        {{ $nav['label'] }}
                    </a>
                @endforeach
            </div>

            <div class="hidden md:flex items-center gap-3">
                <a href="{{ route('contact') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-900 hover:bg-indigo-600 text-white text-sm font-semibold rounded-xl shadow-sm transition-all duration-200 hover:-translate-y-0.5">
                    <span>Konsultasi</span>
                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                </a>
            </div>

            <!-- Hamburger Mobile -->
            <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2.5 rounded-xl text-slate-700 hover:bg-slate-100 transition">
                <i data-lucide="menu" x-show="!mobileMenu" class="w-5 h-5"></i>
                <i data-lucide="x" x-show="mobileMenu" class="w-5 h-5" style="display: none;"></i>
            </button>
        </nav>

        <!-- Menu Mobile Dropdown -->
        <div x-show="mobileMenu" x-transition
             class="md:hidden mx-3 mt-2 bg-white/95 backdrop-blur-xl rounded-2xl border border-slate-200/80 shadow-xl p-4 space-y-1 text-sm font-medium"
             style="display: none;">
            @foreach($navItems as $nav)
                <a href="{{ route($nav['route']) }}"
                   class="block px-4 py-2.5 rounded-xl {{ request()->routeIs($nav['pattern']) ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                    {{ $nav['label'] }}
                </a>
            @endforeach
            <div class="pt-2">
                <a href="{{ route('contact') }}" class="flex items-center justify-center gap-2 w-full py-3 bg-indigo-600 text-white rounded-xl font-semibold">
                    <span>Hubungi Kami</span>
                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </header>

    <!-- Spacer untuk Fixed Header -->
    <div class="h-20"></div>

    <!-- Konten Utama -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer Modern -->
    <footer class="bg-slate-950 text-slate-300 pt-16 pb-10 mt-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(79,70,229,0.18),transparent_45%)] pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-slate-800/80">
                <div class="md:col-span-5 space-y-4">
                    @if(!empty($setting->logo_footer))
                        <img src="{{ asset('storage/'.$setting->logo_footer) }}" alt="{{ $setting->company_name }}" class="h-10 object-contain">
                    @else
                        <h3 class="font-display text-2xl font-extrabold text-white tracking-tight">{{ $setting->company_name ?? 'Company' }}</h3>
                    @endif
                    <p class="text-sm text-slate-400 leading-relaxed max-w-md">{{ $setting->about_short ?? '' }}</p>
                    <div class="flex flex-wrap gap-2 pt-2">
                        @foreach(($setting->social_links ?? []) as $platform => $url)
                            @if($url)
                                <a href="{{ $url }}" target="_blank" rel="noopener"
                                   class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-indigo-600 border border-slate-800 text-xs font-medium capitalize text-slate-300 hover:text-white transition">
                                    {{ $platform }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="md:col-span-3">
                    <h4 class="text-white font-display font-bold mb-4 text-xs uppercase tracking-widest">Eksplorasi</h4>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li><a href="{{ route('about') }}" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-white transition">Layanan & Solusi</a></li>
                        <li><a href="{{ route('portfolios.index') }}" class="hover:text-white transition">Studi Kasus Portofolio</a></li>
                        <li><a href="{{ route('posts.index') }}" class="hover:text-white transition">Wawasan & Artikel</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Hubungi Kami</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4">
                    <h4 class="text-white font-display font-bold mb-4 text-xs uppercase tracking-widest">Kantor & Kontak</h4>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="map-pin" class="w-4 h-4 text-indigo-400 shrink-0 mt-1"></i>
                            <span>{{ $setting->address ?? '-' }}</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="phone" class="w-4 h-4 text-indigo-400 shrink-0"></i>
                            <span>{{ $setting->phone ?? '-' }}</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="mail" class="w-4 h-4 text-indigo-400 shrink-0"></i>
                            <span>{{ $setting->email ?? '-' }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-4">
                <p>&copy; {{ date('Y') }} {{ $setting->company_name ?? 'Company' }}. Hak cipta dilindungi undang-undang.</p>
                <a href="{{ route('sitemap') }}" class="hover:text-slate-300 transition">XML Sitemap</a>
            </div>
        </div>
    </footer>

<!-- Floating WhatsApp Button (Icon Only Bulat) -->
    @if(!empty($setting->whatsapp))
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}?text={{ urlencode('Halo '.$setting->company_name.', saya ingin berkonsultasi mengenai layanan Anda.') }}"
           target="_blank" rel="noopener"
           aria-label="Chat WhatsApp"
           title="Chat via WhatsApp"
           class="fixed bottom-6 right-6 z-50 w-14 h-14 bg-[#25D366] hover:bg-[#1ebe5d] text-white rounded-full shadow-xl shadow-emerald-600/35 flex items-center justify-center transition-all duration-300 hover:scale-110 hover:-translate-y-1">
            <!-- SVG Logo Resmi WhatsApp -->
            <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.758.458 3.475 1.328 4.988L2 22l5.182-1.359a9.927 9.927 0 0 0 4.849 1.26h.004c5.515 0 9.969-4.454 9.969-9.969A9.936 9.936 0 0 0 12.031 2zm5.813 14.262c-.246.693-1.428 1.326-1.976 1.408-.506.076-1.145.108-1.848-.115-.426-.135-.973-.316-1.674-.619-2.946-1.272-4.87-4.24-5.017-4.436-.147-.196-1.198-1.594-1.198-3.041 0-1.447.759-2.159 1.028-2.453.269-.294.588-.368.784-.368.196 0 .392.002.563.01.181.009.423-.069.662.505.246.588.833 2.035.906 2.182.074.147.123.319.025.515-.098.196-.147.319-.294.49-.147.172-.309.383-.441.515-.147.147-.3.306-.129.6.171.294.761 1.256 1.635 2.035 1.124 1.002 2.071 1.313 2.365 1.46.294.147.466.123.638-.074.172-.196.736-.858.932-1.152.196-.294.392-.245.662-.147.269.098 1.716.809 2.01.956.294.147.49.221.563.343.074.123.074.711-.172 1.404z"/>
            </svg>
        </a>
    @endif

    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        lucide.createIcons();
        AOS.init({ duration: 650, once: true, offset: 40 });
    </script>
</body>
</html>