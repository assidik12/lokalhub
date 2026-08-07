@extends('layouts.app')

@section('title', 'LokalHub - Platform Agregator UMKM & Portal Berita Daerah')

@section('content')
<div class="flex flex-col w-full" x-data="{ currentSlide: 0, slidesCount: {{ max(1, $featuredArticles->count()) }} }">
    <!-- Hero / Featured News Carousel -->
    <section class="relative w-full h-[520px] sm:h-[600px] overflow-hidden -mt-16 bg-surface-container-lowest shadow-sm" id="hero-carousel">
        @if($featuredArticles->isEmpty())
            <div class="min-w-full h-full relative flex items-center justify-center bg-primary-container text-on-primary p-8">
                <div class="text-center max-w-xl">
                    <span class="bg-news-vibrant text-on-error font-label-sm text-label-sm px-3 py-1 rounded-full uppercase tracking-wider mb-4 inline-block">Portal Regional</span>
                    <h1 class="font-headline-xl text-headline-xl mb-4 text-white">Selamat Datang di LokalHub</h1>
                    <p class="font-body-lg text-body-lg text-on-primary-container">Platform Agregator Berita Daerah & Direktori UMKM Lokal Terpercaya Kotawaringin Timur.</p>
                </div>
            </div>
        @else
            <div class="absolute inset-0 flex transition-transform duration-500 ease-in-out" 
                 :style="'transform: translateX(-' + (currentSlide * 100) + '%)'">
                @foreach($featuredArticles as $index => $article)
                    <div class="min-w-full h-full relative flex-shrink-0">
                        <div class="absolute inset-0 bg-cover bg-center" 
                             style="background-image: url('{{ $article->image_path ? (str_starts_with($article->image_path, 'http') ? $article->image_path : asset('storage/' . $article->image_path)) : 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1600&q=80' }}')">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-surface-container-lowest via-surface-container-lowest/80 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 w-full max-w-container-max mx-auto px-gutter pb-stack-lg pt-32">
                            <div class="max-w-2xl space-y-3">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="bg-news-vibrant text-on-error font-label-sm text-label-sm px-3 py-1 rounded-full uppercase tracking-wider">Unggulan</span>
                                    <span class="text-on-surface-variant font-label-md text-label-md bg-surface-container px-3 py-1 rounded-full backdrop-blur-md">
                                        {{ $article->category->name }}
                                    </span>
                                </div>
                                <h1 class="font-headline-xl text-2xl sm:text-headline-xl text-on-surface drop-shadow-md leading-tight">
                                    {{ $article->title }}
                                </h1>
                                <p class="font-body-lg text-body-md sm:text-body-lg text-on-surface-variant line-clamp-2">
                                    {{ Str::limit(strip_tags($article->content), 140) }}
                                </p>
                                <a href="{{ route('articles.show', $article->slug) }}" class="inline-flex bg-primary text-on-primary font-label-md text-label-md px-6 py-3 rounded-lg shadow-md hover:bg-on-primary-fixed-variant transition-colors items-center gap-2 group">
                                    <span>Baca Selengkapnya</span>
                                    <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Carousel Controls -->
            <div class="absolute bottom-stack-lg right-gutter max-w-container-max mx-auto flex gap-3 z-10">
                <button @click="currentSlide = (currentSlide - 1 + slidesCount) % slidesCount" 
                        aria-label="Previous slide" 
                        class="w-10 h-10 rounded-full bg-surface/50 backdrop-blur-md hover:bg-surface text-on-surface flex items-center justify-center transition-colors shadow-sm">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>
                <button @click="currentSlide = (currentSlide + 1) % slidesCount" 
                        aria-label="Next slide" 
                        class="w-10 h-10 rounded-full bg-surface text-on-surface flex items-center justify-center transition-colors shadow-md">
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>
            </div>

            <!-- Carousel Indicators -->
            <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex gap-2 z-10">
                @foreach($featuredArticles as $index => $article)
                    <button @click="currentSlide = {{ $index }}" 
                            :class="currentSlide === {{ $index }} ? 'w-8 bg-primary' : 'w-2 bg-surface-variant'" 
                            class="h-2 rounded-full transition-all duration-300"></button>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Global Search & Filter -->
    <section class="max-w-container-max mx-auto px-gutter w-full relative z-20 -mt-8 mb-stack-lg">
        <form method="GET" action="{{ route('umkms.index') }}" class="bg-surface rounded-xl shadow-lg p-6 flex flex-col md:flex-row gap-4 items-center">
            <div class="relative w-full flex-grow">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input name="search" 
                       type="text" 
                       placeholder="Cari berita terkini atau temukan UMKM lokal..." 
                       class="w-full bg-surface-container-lowest font-body-md text-body-md text-on-surface pl-12 pr-4 py-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/50 transition-shadow shadow-sm"/>
            </div>
            <div class="flex gap-4 w-full md:w-auto shrink-0">
                <select name="category" class="bg-surface-container-lowest font-body-md text-body-md text-on-surface-variant px-4 py-4 rounded-lg focus:outline-none shadow-sm cursor-pointer border-none w-full md:w-auto">
                    <option value="">Semua Kategori</option>
                    <option value="news">Berita Regional</option>
                    <option value="umkm">Direktori UMKM</option>
                </select>
                <button type="submit" class="bg-secondary text-on-secondary font-label-md text-label-md px-8 py-4 rounded-lg shadow-md hover:bg-on-secondary-fixed-variant transition-colors whitespace-nowrap">
                    Cari
                </button>
            </div>
        </form>
    </section>

    <!-- Latest News Grid -->
    <section class="max-w-container-max mx-auto px-gutter w-full mb-stack-lg">
        <div class="flex items-end justify-between mb-stack-md">
            <div>
                <h2 class="font-headline-lg text-headline-lg text-on-background mb-2">Berita Terkini</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">Informasi faktual dan terpercaya seputar Kotawaringin Timur.</p>
            </div>
            <a href="{{ route('articles.index') }}" class="hidden md:flex items-center gap-1 font-label-md text-label-md text-primary hover:text-on-primary-fixed-variant transition-colors pb-1 group border-b-2 border-transparent hover:border-primary">
                <span>Lihat Semua Berita</span>
                <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </a>
        </div>

        @if($featuredArticles->isEmpty())
            <div class="bg-surface-container-lowest rounded-xl p-8 text-center border border-surface-variant">
                <p class="text-on-surface-variant">Belum ada artikel berita diterbitkan.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredArticles->take(3) as $article)
                    <article class="bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col h-full group overflow-hidden border border-surface-variant/60">
                        <div class="relative h-48 w-full overflow-hidden">
                            <img src="{{ $article->image_path ? (str_starts_with($article->image_path, 'http') ? $article->image_path : asset('storage/' . $article->image_path)) : 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=800&q=80' }}" 
                                 alt="{{ $article->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-4 left-4 bg-surface-container/90 backdrop-blur-sm text-on-surface font-label-sm text-label-sm px-3 py-1 rounded-full">
                                {{ $article->category->name }}
                            </span>
                        </div>
                        <div class="p-6 flex flex-col flex-grow justify-between">
                            <div>
                                <div class="flex items-center gap-2 mb-3 text-on-surface-variant font-label-sm text-label-sm">
                                    <span>{{ $article->created_at->diffForHumans() }}</span>
                                    <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                                    <span class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">visibility</span> 
                                        {{ number_format($article->view_count) }}
                                    </span>
                                </div>
                                <h3 class="font-headline-md text-xl font-bold text-on-surface mb-3 group-hover:text-primary transition-colors line-clamp-2 leading-snug">
                                    <a href="{{ route('articles.show', $article->slug) }}">
                                        {{ $article->title }}
                                    </a>
                                </h3>
                                <p class="font-body-md text-body-md text-on-surface-variant line-clamp-3 mb-4">
                                    {{ Str::limit(strip_tags($article->content), 120) }}
                                </p>
                            </div>
                            <div class="pt-3 border-t border-surface-variant/50">
                                <a href="{{ route('articles.show', $article->slug) }}" class="inline-flex items-center gap-1 font-label-md text-label-md text-primary hover:text-on-primary-fixed-variant">
                                    <span>Baca Selengkapnya</span>
                                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Structural Divider -->
    <div class="w-full max-w-container-max mx-auto px-gutter py-4">
        <div class="w-full h-px bg-gradient-to-r from-transparent via-surface-variant to-transparent"></div>
    </div>

    <!-- Top UMKM Bento Grid Section -->
    <section class="bg-surface-background w-full py-stack-lg relative overflow-hidden my-stack-lg border-y border-surface-variant/50">
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-0 w-72 h-72 bg-umkm-growth/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/3"></div>
        
        <div class="max-w-container-max mx-auto px-gutter relative z-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-stack-lg gap-6">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="material-symbols-outlined text-verified-badge" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
                        <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider font-bold">LokalHub Agregator</span>
                    </div>
                    <h2 class="font-headline-lg text-headline-lg text-on-background mb-2">Top UMKM Kotim Bulan Ini</h2>
                    <p class="font-body-lg text-body-md text-on-surface-variant">Dukung penggerak ekonomi daerah. Temukan produk lokal berkualitas dari bisnis yang telah diverifikasi oleh tim LokalHub.</p>
                </div>
                <a href="{{ route('umkms.index') }}" class="inline-flex items-center gap-2 bg-umkm-growth text-on-secondary font-label-md text-label-md px-6 py-3 rounded-lg shadow-md hover:bg-on-secondary-fixed-variant transition-colors whitespace-nowrap">
                    <span>Eksplor Direktori</span>
                    <span class="material-symbols-outlined">storefront</span>
                </a>
            </div>

            <!-- UMKM Bento Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                @if($verifiedUmkms->isNotEmpty())
                    @php $firstUmkm = $verifiedUmkms->first(); @endphp
                    <!-- Featured Large Bento Card -->
                    <div class="lg:col-span-8 bg-surface-container-lowest rounded-2xl shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col md:flex-row group border border-surface-variant/60">
                        <div class="md:w-1/2 h-56 md:h-full relative overflow-hidden">
                            <img src="{{ $firstUmkm->banner_path ? (str_starts_with($firstUmkm->banner_path, 'http') ? $firstUmkm->banner_path : asset('storage/' . $firstUmkm->banner_path)) : 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=800&q=80' }}" 
                                 alt="{{ $firstUmkm->business_name }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute top-4 left-4 flex gap-2">
                                <span class="bg-surface-container-lowest text-on-surface font-label-sm text-xs px-3 py-1 rounded-full shadow-sm font-bold">
                                    {{ $firstUmkm->category->name }}
                                </span>
                                <span class="bg-verified-badge text-on-surface font-label-sm text-xs px-2.5 py-1 rounded-full flex items-center gap-1 shadow-sm font-bold">
                                    <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">verified</span> Verified
                                </span>
                            </div>
                        </div>
                        <div class="p-6 sm:p-8 md:w-1/2 flex flex-col justify-between bg-surface-container-lowest space-y-4">
                            <div>
                                <h3 class="font-headline-lg text-2xl font-bold text-on-surface mb-2">
                                    <a href="{{ route('umkms.show', $firstUmkm->slug) }}" class="hover:text-primary transition-colors">
                                        {{ $firstUmkm->business_name }}
                                    </a>
                                </h3>
                                <p class="font-body-md text-xs text-on-surface-variant line-clamp-3">
                                    {{ $firstUmkm->description }}
                                </p>
                            </div>
                            <div class="flex items-center justify-between gap-4 pt-4 border-t border-surface-variant/50">
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $firstUmkm->whatsapp_number) }}" 
                                   target="_blank" 
                                   class="bg-[#25D366] text-white font-label-md text-xs font-bold px-4 py-2.5 rounded-lg flex items-center gap-2 hover:bg-[#1DA851] transition-colors shadow-sm">
                                    <span class="material-symbols-outlined text-[18px]">chat</span>
                                    <span>Hubungi WA</span>
                                </a>
                                <span class="font-label-sm text-xs text-on-surface-variant flex items-center gap-1 truncate">
                                    <span class="material-symbols-outlined text-[16px] text-outline">location_on</span> {{ $firstUmkm->address }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Stats Panel (Bento Right) -->
                <div class="lg:col-span-4 bg-primary rounded-2xl shadow-md p-8 flex flex-col justify-center text-on-primary relative overflow-hidden border border-primary-container">
                    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 150%, #ffffff 0%, transparent 50%);"></div>
                    <h3 class="font-headline-lg text-xl font-bold mb-6 relative z-10 text-white">Tumbuh Bersama Ekonomi Lokal</h3>
                    <div class="grid grid-cols-1 gap-6 relative z-10">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center text-secondary-fixed font-bold text-xl">250+</div>
                            <div>
                                <div class="font-bold text-white text-sm">UMKM Terdaftar</div>
                                <div class="text-xs text-on-primary-container">Aktif mempromosikan produk</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center text-secondary-fixed font-bold text-xl">12K</div>
                            <div>
                                <div class="font-bold text-white text-sm">Pengguna Aktif</div>
                                <div class="text-xs text-on-primary-container">Membaca berita & berbelanja</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Performance/Tech Banner -->
    <section class="max-w-container-max mx-auto px-gutter w-full py-8">
        <div class="bg-surface-container rounded-xl p-6 flex flex-col md:flex-row items-center justify-between gap-6 border border-surface-variant/60 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0">
                    <span class="material-symbols-outlined text-[28px]">speed</span>
                </div>
                <div>
                    <h4 class="font-headline-md text-base font-bold text-on-surface">Performa Tinggi &amp; Andal</h4>
                    <p class="font-body-sm text-xs text-on-surface-variant">Platform LokalHub dibangun menggunakan arsitektur modern (Service Pattern) dan dioptimalkan dengan Laravel 11 untuk akses informasi super cepat.</p>
                </div>
            </div>
            <div class="flex items-center gap-2 font-label-md text-xs font-mono text-on-surface-variant shrink-0 bg-surface-container-highest px-4 py-2 rounded-lg border border-surface-variant/50">
                <span class="material-symbols-outlined text-[16px]">terminal</span> System v2.4.1 (Clean Architecture)
            </div>
        </div>
    </section>
</div>
@endsection
