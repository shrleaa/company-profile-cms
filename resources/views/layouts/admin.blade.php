<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - CMS Company Profile</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Penyelarasan Otomatis Tema Gelap untuk Seluruh Card, Tabel & Form Sub-Menu */
        .admin-workspace .bg-white {
            background-color: #0f172a !important; /* slate-900 */
            border-color: #1e293b !important;     /* slate-800 */
            color: #e2e8f0 !important;
        }
        .admin-workspace .bg-gray-50,
        .admin-workspace .bg-slate-50 {
            background-color: #1e293b !important; /* slate-800 */
            color: #94a3b8 !important;
        }
        .admin-workspace .bg-gray-100,
        .admin-workspace .bg-slate-100 {
            background-color: #1e293b !important;
            color: #e2e8f0 !important;
        }
        .admin-workspace .text-gray-900,
        .admin-workspace .text-gray-800,
        .admin-workspace .text-slate-900,
        .admin-workspace .text-slate-800 {
            color: #f8fafc !important;
        }
        .admin-workspace .text-gray-700,
        .admin-workspace .text-gray-600,
        .admin-workspace .text-slate-700 {
            color: #cbd5e1 !important;
        }
        .admin-workspace .text-gray-500 {
            color: #94a3b8 !important;
        }
        .admin-workspace .border-gray-100,
        .admin-workspace .border-gray-200,
        .admin-workspace .border-t,
        .admin-workspace .border-b,
        .admin-workspace .divide-gray-100 > :not(:last-child) {
            border-color: #1e293b !important;
        }
        .admin-workspace input[type="text"],
        .admin-workspace input[type="email"],
        .admin-workspace input[type="url"],
        .admin-workspace input[type="number"],
        .admin-workspace input[type="date"],
        .admin-workspace input[type="datetime-local"],
        .admin-workspace input[type="password"],
        .admin-workspace select,
        .admin-workspace textarea {
            background-color: #020617 !important; /* slate-950 */
            border-color: #334155 !important;     /* slate-700 */
            color: #f8fafc !important;
        }
        .admin-workspace input:focus,
        .admin-workspace select:focus,
        .admin-workspace textarea:focus {
            border-color: #6366f1 !important;
            outline: none !important;
        }
/* CKEditor Dark Theme Lengkap (Toolbar Terang + Dropdown & Tabel Gelap) */
        .admin-workspace .ck.ck-editor__main > .ck-editor__editable {
            background-color: #020617 !important;
            color: #f8fafc !important;
            border-color: #334155 !important;
            min-height: 220px;
        }
        .admin-workspace .ck.ck-toolbar {
            background-color: #1e293b !important;
            border-color: #334155 !important;
        }
        .admin-workspace .ck.ck-toolbar .ck-button,
        .admin-workspace .ck.ck-toolbar .ck-button .ck-button__label,
        .admin-workspace .ck.ck-dropdown .ck-dropdown__button {
            color: #f8fafc !important;
        }
        .admin-workspace .ck.ck-toolbar .ck-button .ck-icon,
        .admin-workspace .ck.ck-toolbar .ck-button .ck-icon * {
            color: #f8fafc !important;
            fill: #f8fafc !important;
        }
        .admin-workspace .ck.ck-toolbar .ck-button:hover,
        .admin-workspace .ck.ck-toolbar .ck-button.ck-on {
            background-color: #334155 !important;
            color: #ffffff !important;
        }
        .admin-workspace .ck.ck-toolbar__separator {
            background-color: #475569 !important;
        }
        /* Pop-up Dropdown, Pilihan Paragraph & Grid Sisip Tabel CKEditor */
        .ck.ck-dropdown__panel,
        .ck.ck-list,
        .ck.ck-balloon-panel,
        .ck.ck-insert-table-dropdown__grid {
            background-color: #0f172a !important;
            border-color: #334155 !important;
            color: #f8fafc !important;
        }
        .ck.ck-list__item .ck-button {
            color: #e2e8f0 !important;
        }
        .ck.ck-list__item .ck-button:hover,
        .ck.ck-list__item .ck-button.ck-on {
            background-color: #334155 !important;
            color: #ffffff !important;
        }
        .ck.ck-insert-table-dropdown-grid-box {
            border-color: #475569 !important;
            background-color: #1e293b !important;
        }
        .ck.ck-insert-table-dropdown-grid-box.ck-on {
            background-color: #4f46e5 !important;
            border-color: #818cf8 !important;
        }
        .ck.ck-insert-table-dropdown__label {
            color: #cbd5e1 !important;
        }
        /* Tabel di dalam area ketik CKEditor */
        .admin-workspace .ck-content .table table,
        .admin-workspace .ck-content .table table td,
        .admin-workspace .ck-content .table table th {
            background-color: #0f172a !important;
            border-color: #475569 !important;
            color: #f8fafc !important;
        }

        /* Perbaikan Garis Tabel & Badge Status/Role Tema Gelap */
        .admin-workspace table,
        .admin-workspace thead,
        .admin-workspace tbody,
        .admin-workspace tr,
        .admin-workspace th,
        .admin-workspace td,
        .admin-workspace .divide-y > :not(:first-child) {
            border-color: #1e293b !important;
            --tw-divide-opacity: 1 !important;
        }
        .admin-workspace tbody tr:hover {
            background-color: rgba(30, 41, 59, 0.55) !important;
        }
        /* Badge Status & Role Dark Mode */
        .admin-workspace .bg-emerald-100 {
            background-color: rgba(16, 185, 129, 0.16) !important;
            color: #6ee7b7 !important;
            border: 1px solid rgba(16, 185, 129, 0.3) !important;
        }
        .admin-workspace .bg-purple-100 {
            background-color: rgba(168, 85, 247, 0.16) !important;
            color: #d8b4fe !important;
            border: 1px solid rgba(168, 85, 247, 0.3) !important;
        }
        .admin-workspace .bg-blue-100 {
            background-color: rgba(59, 130, 246, 0.16) !important;
            color: #93c5fd !important;
            border: 1px solid rgba(59, 130, 246, 0.3) !important;
        }
        .admin-workspace .bg-amber-100 {
            background-color: rgba(245, 158, 11, 0.16) !important;
            color: #fcd34d !important;
            border: 1px solid rgba(245, 158, 11, 0.3) !important;
        }
        .admin-workspace .bg-red-100 {
            background-color: rgba(239, 68, 68, 0.16) !important;
            color: #fca5a5 !important;
            border: 1px solid rgba(239, 68, 68, 0.3) !important;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-950 font-sans antialiased text-slate-100" x-data="{ sidebarOpen: false }">

<div class="min-h-screen flex">
    <!-- Overlay Mobile -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs z-20 lg:hidden" style="display: none;"></div>

    <!-- Sidebar Navigasi -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-30 w-68 bg-slate-900 text-slate-300 border-r border-slate-800 transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-0 flex flex-col">

        <div class="h-16 flex items-center justify-between px-6 bg-slate-950/80 border-b border-slate-800/80">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 font-display text-lg font-extrabold tracking-tight text-white">
                <span class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-sm shadow-md shadow-indigo-500/30">CP</span>
                <span>CMS <span class="text-indigo-400">Studio</span></span>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <nav class="flex-1 px-3.5 py-5 space-y-1 overflow-y-auto text-sm">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/25' : 'hover:bg-slate-800/80 hover:text-white' }}">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                <span>Dashboard</span>
            </a>

            <div class="pt-5 pb-1.5 px-3.5 text-[11px] font-bold uppercase tracking-widest text-slate-500">Manajemen Konten</div>

            @php
                $unreadCount = \App\Models\ContactMessage::where('is_read', false)->count();
                $contentMenus = [
                    ['route' => 'admin.sliders.index', 'pattern' => 'admin.sliders.*', 'label' => 'Hero Slider', 'icon' => 'image'],
                    ['route' => 'admin.services.index', 'pattern' => 'admin.services.*', 'label' => 'Layanan & Produk', 'icon' => 'layers'],
                    ['route' => 'admin.portfolios.index', 'pattern' => 'admin.portfolios.*', 'label' => 'Portofolio', 'icon' => 'briefcase'],
                    ['route' => 'admin.posts.index', 'pattern' => 'admin.posts.*', 'label' => 'Artikel / Blog', 'icon' => 'file-text'],
                    ['route' => 'admin.teams.index', 'pattern' => 'admin.teams.*', 'label' => 'Tim & Manajemen', 'icon' => 'users'],
                    ['route' => 'admin.clients.index', 'pattern' => 'admin.clients.*', 'label' => 'Klien & Mitra', 'icon' => 'building-2'],
                    ['route' => 'admin.testimonials.index', 'pattern' => 'admin.testimonials.*', 'label' => 'Testimoni', 'icon' => 'message-square-quote'],
                    ['route' => 'admin.messages.index', 'pattern' => 'admin.messages.*', 'label' => 'Pesan Masuk', 'icon' => 'inbox', 'badge' => $unreadCount],
                ];
            @endphp

            @foreach($contentMenus as $menu)
                @if(Route::has($menu['route']))
                    <a href="{{ route($menu['route']) }}"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs($menu['pattern']) ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/25' : 'hover:bg-slate-800/80 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <i data-lucide="{{ $menu['icon'] }}" class="w-4 h-4"></i>
                            <span>{{ $menu['label'] }}</span>
                        </span>
                        @if(!empty($menu['badge']))
                            <span class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-amber-500 text-slate-950">{{ $menu['badge'] }}</span>
                        @endif
                    </a>
                @endif
            @endforeach

            @if(auth()->user()->isSuperAdmin())
                <div class="pt-5 pb-1.5 px-3.5 text-[11px] font-bold uppercase tracking-widest text-slate-500">Pengaturan Sistem</div>

                @if(Route::has('admin.settings.edit'))
                    <a href="{{ route('admin.settings.edit') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.settings.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/25' : 'hover:bg-slate-800/80 hover:text-white' }}">
                        <i data-lucide="settings" class="w-4 h-4"></i>
                        <span>Profil Perusahaan</span>
                    </a>
                @endif

                @if(Route::has('admin.seo.index'))
                    <a href="{{ route('admin.seo.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.seo.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/25' : 'hover:bg-slate-800/80 hover:text-white' }}">
                        <i data-lucide="search-check" class="w-4 h-4"></i>
                        <span>SEO Halaman Statis</span>
                    </a>
                @endif

                @if(Route::has('admin.users.index'))
                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/25' : 'hover:bg-slate-800/80 hover:text-white' }}">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                        <span>Manajemen User</span>
                    </a>
                @endif
            @endif
        </nav>

        <div class="p-4 border-t border-slate-800 bg-slate-950/60">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-full bg-indigo-600/20 border border-indigo-500/40 flex items-center justify-center text-indigo-300 font-bold text-xs">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-indigo-400 uppercase tracking-wider">{{ str_replace('_', ' ', auth()->user()->role) }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xs font-semibold text-red-400 bg-red-500/10 hover:bg-red-500/20 rounded-xl transition">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-slate-900/90 backdrop-blur-md border-b border-slate-800 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-10">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl text-slate-300 hover:bg-slate-800">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <h1 class="text-lg font-extrabold tracking-tight text-white">@yield('header', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-3 text-sm">
                <a href="{{ url('/') }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-indigo-500/15 text-indigo-300 hover:bg-indigo-500/25 border border-indigo-500/20 font-semibold text-xs transition">
                    <span>Lihat Website</span>
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                </a>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 admin-workspace">
            @if(session('success'))
                <div style="background-color: #1e293b; border: 1px solid #334155; color: #ffffff;"
                     class="mb-5 p-4 rounded-2xl text-sm flex justify-between items-center shadow-lg">
                    <span class="flex items-center gap-2.5 font-medium text-white">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-400 shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </span>
                    <button onclick="this.parentElement.remove()" class="text-slate-400 hover:text-white font-bold px-2">✕</button>
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div style="background-color: #1e293b; border: 1px solid #ef4444; color: #ffffff;"
                     class="mb-5 p-4 rounded-2xl text-sm shadow-lg">
                    @if(session('error'))
                        <p class="font-medium text-red-400">{{ session('error') }}</p>
                    @endif
                    @if($errors->any())
                        <ul class="list-disc list-inside space-y-1 text-red-300">
                            @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                        </ul>
                    @endif
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>
@stack('scripts')
</body>
</html>