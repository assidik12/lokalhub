<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'LokalHub - Platform Agregator UMKM & Portal Berita Daerah')</title>
    <meta name="description" content="Portal Berita Daerah & Direktori Bisnis UMKM Terpercaya. Temukan informasi terkini dan dukung UMKM lokal daerah.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Tailwind CSS (Vite / CDN fallback for instant high aesthetics) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .glass-nav {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col antialiased selection:bg-indigo-500 selection:text-white">

    <!-- Glassmorphic Navbar -->
    <nav class="sticky top-0 z-50 glass-nav border-b border-slate-800/80 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-indigo-600 via-violet-600 to-amber-500 flex items-center justify-center shadow-lg shadow-indigo-500/30 group-hover:scale-105 transition-transform duration-300">
                            <span class="text-white font-extrabold text-xl tracking-wider">LH</span>
                        </div>
                        <div>
                            <span class="text-2xl font-black bg-gradient-to-r from-white via-slate-100 to-slate-400 bg-clip-text text-transparent tracking-tight">LokalHub</span>
                            <span class="block text-xs font-semibold text-amber-400 tracking-widest uppercase">Kotim Digital</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 {{ request()->routeIs('home') ? 'bg-indigo-600/30 text-indigo-400 border border-indigo-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Beranda
                    </a>
                    <a href="{{ route('articles.index') }}" class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 {{ request()->routeIs('articles.*') ? 'bg-indigo-600/30 text-indigo-400 border border-indigo-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Berita Daerah
                    </a>
                    <a href="{{ route('umkms.index') }}" class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 {{ request()->routeIs('umkms.*') ? 'bg-indigo-600/30 text-indigo-400 border border-indigo-500/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Direktori UMKM
                    </a>
                </div>

                <!-- Right Action / Auth Buttons -->
                <div class="flex items-center space-x-3">
                    @auth
                        @role('admin')
                            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-lg text-sm font-bold bg-amber-500/20 text-amber-300 border border-amber-500/40 hover:bg-amber-500/30 transition-all shadow-md">
                                ⚡ Admin Panel
                            </a>
                        @endrole
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-lg text-sm font-semibold text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition-all">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg text-sm font-semibold text-slate-300 hover:text-white transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 shadow-lg shadow-indigo-600/30 transition-all hover:scale-105">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 border-t border-slate-800/80 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="space-y-4 md:col-span-2">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 rounded-lg bg-gradient-to-tr from-indigo-600 to-amber-500 flex items-center justify-center font-bold text-white">
                            LH
                        </div>
                        <span class="text-xl font-black text-white">LokalHub</span>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed max-w-md">
                        Platform Agregator Bisnis UMKM dan Portal Informasi Berita Daerah. Mendorong pertumbuhan ekonomi lokal dengan teknologi tinggi dan transparansi informasi.
                    </p>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Navigasi Utama</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-indigo-400 transition-colors">Beranda</a></li>
                        <li><a href="{{ route('articles.index') }}" class="hover:text-indigo-400 transition-colors">Berita Daerah</a></li>
                        <li><a href="{{ route('umkms.index') }}" class="hover:text-indigo-400 transition-colors">Direktori UMKM</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Metrik Kinerja</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li class="flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>Eager Loading Enabled</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            <span>Cache Layer Active</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                            <span>Query Count &le; 5 DB Queries</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-800 mt-12 pt-8 text-center text-xs text-slate-500">
                &copy; {{ date('Y') }} LokalHub. Developed as Portfolio Proof of Concept for LokalKotim.ID.
            </div>
        </div>
    </footer>

</body>
</html>
