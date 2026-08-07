<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'LokalHub - Platform Agregator UMKM & Portal Berita Regional')</title>
    <meta name="description" content="Portal Berita Daerah & Direktori Bisnis UMKM Terpercaya Kotawaringin Timur.">

    <!-- Tailwind CSS & JS (Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        ::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="bg-background font-sans text-body-md text-on-surface min-h-screen flex flex-col antialiased">

    <!-- Header Navigation -->
    <header class="fixed top-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-md shadow-[0_1px_8px_rgba(0,0,0,0.04)] border-b border-surface-variant">
        <div class="h-16 max-w-container-max mx-auto px-gutter flex items-center justify-between">
            <!-- Brand Logo -->
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 rounded-lg bg-primary flex items-center justify-center text-on-primary font-bold text-lg shadow-sm group-hover:bg-primary-container transition-colors">
                        LH
                    </div>
                    <span class="font-bold text-xl text-primary tracking-tight hidden sm:block">LokalHub</span>
                </a>
            </div>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-8 h-full">
                <a href="{{ route('home') }}" 
                   class="transition-colors py-5 text-sm font-semibold {{ request()->routeIs('home') ? 'text-primary border-b-2 border-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Beranda
                </a>
                <a href="{{ route('articles.index') }}" 
                   class="transition-colors py-5 text-sm font-semibold {{ request()->routeIs('articles.*') ? 'text-primary border-b-2 border-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Berita
                </a>
                <a href="{{ route('umkms.index') }}" 
                   class="transition-colors py-5 text-sm font-semibold {{ request()->routeIs('umkms.*') ? 'text-primary border-b-2 border-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Direktori UMKM
                </a>
                @auth
                    @role('admin')
                        <a href="{{ route('admin.dashboard') }}" 
                           class="transition-colors py-5 text-sm font-semibold text-news-vibrant hover:text-red-700 font-bold">
                            Dashboard Admin
                        </a>
                    @endrole
                @endauth
            </nav>

            <!-- Actions / Auth Buttons -->
            <div class="flex items-center gap-4">
                <a href="{{ route('umkms.index') }}" class="p-2 text-on-surface-variant hover:bg-surface-container rounded-full transition-colors" title="Cari">
                    <span class="material-symbols-outlined">search</span>
                </a>

                @auth
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-semibold text-on-surface-variant hidden sm:inline">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-error bg-error-container/40 hover:bg-error-container transition-colors">
                                Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold text-on-surface-variant hover:text-primary transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="bg-primary text-on-primary text-xs font-bold px-4 py-2 rounded-lg hover:bg-primary-container transition-colors shadow-sm">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="w-full pt-16 flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-surface-container-lowest border-t border-surface-variant mt-stack-lg py-stack-lg">
        <div class="max-w-container-max mx-auto px-gutter grid grid-cols-1 md:grid-cols-4 gap-stack-md">
            <div class="md:col-span-2 space-y-3">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded bg-primary flex items-center justify-center text-on-primary font-bold text-xs">LH</div>
                    <span class="font-bold text-lg text-primary">LokalHub</span>
                </div>
                <p class="text-body-md text-on-surface-variant max-w-md">
                    Platform Agregator Regional terdepan yang menghubungkan portal berita daerah dan direktori UMKM lokal secara berkinerja tinggi.
                </p>
            </div>
            <div>
                <h4 class="font-label-md text-label-md text-primary uppercase tracking-wider mb-3">Tautan Langsung</h4>
                <ul class="space-y-2 text-sm text-on-surface-variant">
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a></li>
                    <li><a href="{{ route('articles.index') }}" class="hover:text-primary transition-colors">Berita Regional</a></li>
                    <li><a href="{{ route('umkms.index') }}" class="hover:text-primary transition-colors">Direktori UMKM</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-label-md text-label-md text-primary uppercase tracking-wider mb-3">Standar Kinerja</h4>
                <ul class="space-y-2 text-xs text-on-surface-variant">
                    <li class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-umkm-growth"></span>
                        <span>Service Pattern Architecture</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-verified-badge"></span>
                        <span>Cache Layer Memory Active</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-primary"></span>
                        <span>Zero N+1 Query Bottlenecks</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="max-w-container-max mx-auto px-gutter mt-stack-md pt-stack-sm border-t border-surface-variant text-center text-xs text-on-surface-variant">
            &copy; {{ date('Y') }} LokalHub Modern Civic Edition. Portofolio Pengembang LokalKotim.ID.
        </div>
    </footer>

</body>
</html>
