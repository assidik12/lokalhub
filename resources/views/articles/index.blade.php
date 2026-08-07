@extends('layouts.app')

@section('title', 'Portal Berita Regional - LokalHub')

@section('content')
<div class="flex flex-col w-full bg-surface">
    <!-- News Header & Categories -->
    <div class="w-full bg-surface-container-lowest pb-stack-md pt-stack-sm shadow-sm relative z-10 border-b border-surface-variant/40">
        <div class="max-w-container-max mx-auto px-gutter">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-stack-md mb-stack-md">
                <div>
                    <h1 class="font-headline-xl text-3xl sm:text-headline-xl text-on-surface mb-1">Portal Berita Regional</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant">Informasi terkini dan terpercaya seputar Kotawaringin Timur.</p>
                </div>
                <!-- Search -->
                <form method="GET" action="{{ route('articles.index') }}" class="w-full md:w-[320px] relative">
                    <input name="search" 
                           type="text" 
                           value="{{ request()->query('search') }}" 
                           placeholder="Cari berita..." 
                           class="w-full bg-surface rounded-full py-3 pl-4 pr-12 font-body-md text-sm text-on-surface placeholder:text-outline-variant focus:outline-none focus:ring-1 focus:ring-primary shadow-sm border-none"/>
                    @if($categorySlug)
                        <input type="hidden" name="category" value="{{ $categorySlug }}">
                    @endif
                    <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 p-2 text-primary hover:text-primary-fixed-variant transition-colors rounded-full flex items-center justify-center">
                        <span class="material-symbols-outlined">search</span>
                    </button>
                </form>
            </div>

            <!-- Categories Pills -->
            <div class="flex overflow-x-auto gap-3 pb-2 snap-x hide-scrollbar">
                <a href="{{ route('articles.index') }}" 
                   class="shrink-0 snap-start px-5 py-2 rounded-full font-label-md text-xs font-bold transition-colors {{ !$categorySlug ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface hover:bg-surface-container-highest' }}">
                    Semua Berita
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('articles.index', ['category' => $cat->slug]) }}" 
                       class="shrink-0 snap-start px-5 py-2 rounded-full font-label-md text-xs font-bold transition-colors {{ $categorySlug === $cat->slug ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface hover:bg-surface-container-highest' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="max-w-container-max w-full mx-auto px-gutter py-stack-lg">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-stack-lg">
            <!-- Left Column: News Feed -->
            <div class="lg:col-span-8 flex flex-col gap-stack-md">
                @if($articles->isEmpty())
                    <div class="bg-surface-container-lowest rounded-xl p-12 text-center border border-surface-variant">
                        <span class="material-symbols-outlined text-[48px] text-outline mb-2">newspaper</span>
                        <h3 class="font-headline-md text-lg font-bold text-on-surface mb-1">Belum Ada Artikel</h3>
                        <p class="text-body-md text-on-surface-variant text-sm">Tidak ditemukan artikel berita untuk kategori atau kata kunci ini.</p>
                    </div>
                @else
                    @if(!$categorySlug && $articles->currentPage() === 1 && $articles->first())
                        @php $headline = $articles->first(); @endphp
                        <!-- Headline Featured -->
                        <article class="group relative rounded-xl overflow-hidden bg-surface-container-lowest shadow-md transition-transform hover:-translate-y-1 cursor-pointer">
                            <div class="w-full h-[380px] bg-cover bg-center" 
                                 style="background-image: url('{{ $headline->image_path ? (str_starts_with($headline->image_path, 'http') ? $headline->image_path : asset('storage/' . $headline->image_path)) : 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1200&q=80' }}')">
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent"></div>
                            <div class="absolute bottom-0 left-0 p-6 w-full">
                                <span class="inline-block bg-news-vibrant text-on-primary px-3 py-1 rounded-sm font-label-sm text-xs font-bold uppercase mb-2">
                                    {{ $headline->category->name }}
                                </span>
                                <h2 class="font-headline-lg text-2xl sm:text-headline-lg text-white mb-2 leading-tight group-hover:text-primary-fixed transition-colors">
                                    <a href="{{ route('articles.show', $headline->slug) }}">
                                        {{ $headline->title }}
                                    </a>
                                </h2>
                                <div class="flex items-center gap-4 text-white/80 font-label-md text-xs">
                                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">calendar_today</span> {{ $headline->created_at->format('d M Y') }}</span>
                                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">visibility</span> {{ number_format($headline->view_count) }} tayangan</span>
                                </div>
                            </div>
                        </article>
                        <div class="w-full h-px bg-surface-variant my-2"></div>
                    @endif

                    <!-- News List -->
                    <div class="flex flex-col gap-4">
                        @foreach($articles as $article)
                            <article class="flex flex-col sm:flex-row gap-4 group cursor-pointer bg-surface-container-lowest rounded-xl p-4 shadow-sm hover:shadow-md transition-shadow border border-surface-variant/50">
                                <div class="sm:w-[240px] shrink-0 h-[160px] rounded-lg overflow-hidden bg-surface-container">
                                    <img src="{{ $article->image_path ? (str_starts_with($article->image_path, 'http') ? $article->image_path : asset('storage/' . $article->image_path)) : 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=600&q=80' }}" 
                                         alt="{{ $article->title }}" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </div>
                                <div class="flex flex-col justify-between flex-1">
                                    <div>
                                        <span class="text-news-vibrant font-label-sm text-xs font-bold uppercase mb-1 block">
                                            {{ $article->category->name }}
                                        </span>
                                        <h3 class="font-headline-md text-lg font-bold text-on-surface mb-2 group-hover:text-primary transition-colors leading-snug line-clamp-2">
                                            <a href="{{ route('articles.show', $article->slug) }}">
                                                {{ $article->title }}
                                            </a>
                                        </h3>
                                        <p class="font-body-md text-xs text-on-surface-variant line-clamp-2 mb-3">
                                            {{ Str::limit(strip_tags($article->content), 120) }}
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-4 text-outline font-label-sm text-xs">
                                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[15px]">calendar_today</span> {{ $article->created_at->format('d M Y') }}</span>
                                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[15px]">visibility</span> {{ number_format($article->view_count) }}</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-stack-md flex justify-center">
                        {{ $articles->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>

            <!-- Right Column: Sidebar -->
            <aside class="lg:col-span-4 flex flex-col gap-stack-lg">
                <!-- Trending / Terpopuler -->
                <div class="bg-surface-container-lowest rounded-xl p-stack-md shadow-sm border border-surface-variant/50">
                    <div class="flex items-center gap-2 mb-stack-md border-b border-surface-variant pb-3">
                        <span class="material-symbols-outlined text-news-vibrant" style="font-variation-settings: 'FILL' 1;">trending_up</span>
                        <h3 class="font-headline-md text-lg font-bold text-on-surface">Berita Terpopuler</h3>
                    </div>
                    <div class="flex flex-col gap-4">
                        @foreach($articles->sortByDesc('view_count')->take(4) as $index => $trending)
                            <a href="{{ route('articles.show', $trending->slug) }}" class="group flex gap-4 items-start pb-3 border-b border-surface-variant/40 last:border-none">
                                <span class="text-2xl font-bold text-surface-variant group-hover:text-primary transition-colors w-8 flex-shrink-0">
                                    0{{ $index + 1 }}
                                </span>
                                <div>
                                    <h4 class="font-body-md text-xs font-bold text-on-surface leading-snug line-clamp-2 group-hover:text-primary transition-colors">
                                        {{ $trending->title }}
                                    </h4>
                                    <span class="text-outline font-label-sm text-[11px] mt-1 block">
                                        {{ number_format($trending->view_count) }} tayangan
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Newsletter Widget -->
                <div class="bg-primary-container rounded-xl p-stack-md shadow-sm relative overflow-hidden text-on-primary">
                    <div class="absolute -right-12 -top-12 w-32 h-32 bg-primary blur-3xl opacity-50 rounded-full"></div>
                    <div class="relative z-10 space-y-3">
                        <span class="material-symbols-outlined text-white text-3xl block" style="font-variation-settings: 'FILL' 1;">mail</span>
                        <h3 class="font-headline-md text-base font-bold text-white">Langganan Buletin</h3>
                        <p class="font-body-md text-xs text-on-primary-container">Dapatkan ringkasan berita penting mingguan langsung ke kotak masuk Anda.</p>
                        <div class="flex flex-col gap-2 pt-2">
                            <input type="email" placeholder="Alamat email..." class="w-full bg-surface-container-lowest rounded-lg py-2.5 px-3.5 font-body-md text-xs text-on-surface placeholder:text-outline-variant focus:outline-none border-none"/>
                            <button class="w-full bg-primary-fixed text-on-primary-fixed py-2.5 px-4 rounded-lg font-label-md text-xs font-bold hover:bg-primary-fixed-dim transition-colors">Daftar Sekarang</button>
                        </div>
                    </div>
                </div>

                <!-- Weather Widget -->
                <div class="bg-surface-container-lowest rounded-xl p-4 shadow-sm flex items-center justify-between border-l-4 border-secondary-fixed border-t border-r border-b border-surface-variant/40">
                    <div>
                        <span class="font-label-sm text-[11px] text-outline block mb-0.5">Cuaca Hari Ini (Sampit)</span>
                        <div class="flex items-baseline gap-2">
                            <span class="font-headline-lg text-2xl font-bold text-on-surface">32°C</span>
                            <span class="font-body-md text-xs text-on-surface-variant">Cerah Berawan</span>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-4xl text-verified-badge" style="font-variation-settings: 'FILL' 1;">partly_cloudy_day</span>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection
