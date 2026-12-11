<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lupa Password - CMS Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-text-fill-color: #f8fafc !important;
            -webkit-box-shadow: 0 0 0px 1000px #020617 inset !important;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 flex flex-col justify-center items-center p-4">

    <div class="w-full max-w-md">
        <!-- Brand Header (Teks Biasa, Tidak Bisa Diklik) -->
        <div class="text-center mb-8 select-none">
            <div class="inline-flex items-center gap-2.5">
                <span class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-display font-extrabold text-base shadow-md shadow-indigo-500/30">
                    CP
                </span>
                <span class="font-display text-2xl font-extrabold tracking-tight text-white">
                    CMS <span class="text-indigo-400">Studio</span>
                </span>
            </div>
            <p class="mt-2 text-sm text-slate-400">Pemulihan Akses Password Admin</p>
        </div>

        <!-- Card Forgot Password -->
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-7 sm:p-8 shadow-xl">
            <p class="text-xs text-slate-400 leading-relaxed mb-5">
                Lupa password akun Anda? Masukkan alamat email yang terdaftar dan kami akan mengirimkan tautan untuk mengatur ulang password Anda.
            </p>

            @if (session('status'))
                <div style="background-color: #1e293b; border: 1px solid #334155; color: #ffffff;"
                     class="mb-5 p-3.5 rounded-xl text-xs font-medium flex items-center gap-2">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Email Administrator</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 pointer-events-none">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                               placeholder="admin@company.com"
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-950 border border-slate-700 text-sm text-white placeholder-slate-600 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition">
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit -->
                <button type="submit"
                        class="w-full py-3.5 px-4 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm rounded-xl shadow-md shadow-indigo-600/25 flex items-center justify-center gap-2 transition">
                    <span>Reset Password</span>
                </button>
            </form>
        </div>

        <!-- Kembali ke Halaman Login -->
        <div class="mt-6 text-center">
            <a href="{{ url('/admin/login') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-400 hover:text-white transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Halaman Login</span>
            </a>
        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>lucide.createIcons();</script>
</body>
</html>