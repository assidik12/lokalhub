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

    <!-- Verified UMKM Directory Showcase -->
    <section class="max-w-container-max mx-auto px-gutter w-full my-stack-lg">
        <div class="flex items-end justify-between mb-stack-md">
            <div>
                <span class="text-label-sm text-umkm-growth font-bold uppercase tracking-wider">Terverifikasi</span>
                <h2 class="font-headline-lg text-headline-lg text-on-background mb-1">Direktori UMKM Unggulan</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">Usaha mikro, kecil, dan menengah lokal terverifikasi di Kotawaringin Timur.</p>
            </div>
            <a href="{{ route('umkms.index') }}" class="hidden md:flex items-center gap-1 font-label-md text-label-md text-secondary hover:text-on-secondary-fixed-variant transition-colors pb-1 group border-b-2 border-transparent hover:border-secondary">
                <span>Jelajahi Direktori UMKM</span>
                <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </a>
        </div>

        @if($verifiedUmkms->isEmpty())
            <div class="bg-surface-container-lowest rounded-xl p-8 text-center border border-surface-variant">
                <p class="text-on-surface-variant">Belum ada UMKM terverifikasi.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($verifiedUmkms as $umkm)
                    <article class="umkm-item bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-shadow overflow-hidden flex flex-col h-full border border-surface-variant/60">
                        <div class="relative w-full h-44">
                            <div class="w-full h-full bg-cover bg-center" 
                                 style="background-image: url('{{ $umkm->banner_path ? (str_starts_with($umkm->banner_path, 'http') ? $umkm->banner_path : asset('storage/' . $umkm->banner_path)) : 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=600&q=80' }}')">
                            </div>
                            @if($umkm->is_verified)
                                <div class="absolute top-3 left-3 bg-verified-badge text-on-surface px-2.5 py-1 rounded-full flex items-center gap-1 shadow-sm backdrop-blur-sm bg-opacity-95">
                                    <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">verified</span>
                                    <span class="font-label-sm text-xs font-bold">Terverifikasi</span>
                                </div>
                            @endif
                        </div>
                        <div class="p-5 flex flex-col flex-grow justify-between space-y-4">
                            <div>
                                <div class="flex items-start justify-between gap-2 mb-2">
                                    <h3 class="font-headline-md text-lg font-bold text-on-surface leading-tight line-clamp-1">
                                        <a href="{{ route('umkms.show', $umkm->slug) }}" class="hover:text-primary transition-colors">
                                            {{ $umkm->business_name }}
                                        </a>
                                    </h3>
                                </div>
                                <span class="inline-block bg-surface-container px-2 py-0.5 rounded text-[11px] font-label-sm text-on-surface-variant uppercase tracking-wide mb-2">
                                    {{ $umkm->category->name }}
                                </span>
                                <p class="font-body-md text-xs text-on-surface-variant line-clamp-2">
                                    {{ $umkm->description }}
                                </p>
                            </div>
                            <div class="space-y-3 pt-3 border-t border-surface-variant/50">
                                <div class="flex items-center gap-1.5 text-on-surface-variant font-label-sm text-xs truncate">
                                    <span class="material-symbols-outlined text-[16px] text-outline">location_on</span>
                                    <span class="truncate">{{ $umkm->address }}</span>
                                </div>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->whatsapp_number) }}" 
                                   target="_blank" 
                                   class="w-full bg-umkm-growth hover:bg-umkm-growth/90 text-on-secondary py-2.5 rounded-lg flex items-center justify-center gap-2 transition-colors text-xs font-bold shadow-sm">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"></path></svg>
                                    <span>Hubungi WA</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
