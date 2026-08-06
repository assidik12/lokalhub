@extends('layouts.app')

@section('title', 'LokalHub - Portal Berita & Direktori UMKM Daerah')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden pt-12 pb-20 bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950 border-b border-slate-800/80">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-96 bg-gradient-to-r from-indigo-500/10 via-violet-500/10 to-amber-500/10 blur-3xl pointer-events-none rounded-full"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto space-y-6">
            <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-xs font-semibold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                <span>Portal Resmi Agregator Regional</span>
            </div>
            
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-tight">
                Pusat Berita & Direktori <span class="bg-gradient-to-r from-indigo-400 via-violet-400 to-amber-400 bg-clip-text text-transparent">UMKM Lokal</span>
            </h1>

            <p class="text-lg text-slate-300 leading-relaxed font-normal">
                Menyajikan berita terkini daerah dan membuka akses langsung ke ratusan usaha produk lokal berkualitas. Terhubung langsung melalui WhatsApp dengan satu klik.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
                <a href="{{ route('umkms.index') }}" class="w-full sm:w-auto px-8 py-4 rounded-xl text-base font-bold text-white bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 shadow-xl shadow-indigo-600/30 transition-all hover:scale-105 flex items-center justify-center space-x-2">
                    <span>Cari Produk UMKM</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
                <a href="{{ route('articles.index') }}" class="w-full sm:w-auto px-8 py-4 rounded-xl text-base font-bold text-slate-200 bg-slate-800/80 hover:bg-slate-800 border border-slate-700 hover:border-slate-600 transition-all flex items-center justify-center space-x-2">
                    <span>Baca Berita Terbaru</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured News Section (Cached Queries) -->
<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-10">
        <div>
            <span class="text-xs font-bold text-amber-400 uppercase tracking-widest">Update Terkini</span>
            <h2 class="text-3xl font-extrabold text-white tracking-tight">Berita Unggulan Daerah</h2>
        </div>
        <a href="{{ route('articles.index') }}" class="text-sm font-semibold text-indigo-400 hover:text-indigo-300 flex items-center space-x-1">
            <span>Lihat Semua Berita</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

    @if($featuredArticles->isEmpty())
        <div class="bg-slate-900/60 rounded-2xl p-12 text-center border border-slate-800">
            <p class="text-slate-400">Belum ada berita unggulan saat ini.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredArticles as $article)
                <article class="bg-slate-900/70 rounded-2xl overflow-hidden border border-slate-800 hover:border-indigo-500/50 transition-all duration-300 hover:-translate-y-1.5 group flex flex-col">
                    <div class="relative h-52 overflow-hidden bg-slate-800">
                        <img src="{{ $article->image_path ? (str_starts_with($article->image_path, 'http') ? $article->image_path : asset('storage/' . $article->image_path)) : 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=800&q=80' }}" 
                             alt="{{ $article->title }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold bg-indigo-600/90 text-white backdrop-blur-md shadow-md">
                            {{ $article->category->name }}
                        </span>
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <div class="flex items-center space-x-3 text-xs text-slate-400">
                                <span>{{ $article->created_at->format('d M Y') }}</span>
                                <span>&bull;</span>
                                <span class="flex items-center space-x-1 text-slate-400">
                                    <svg class="w-3.5 h-3.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>{{ number_format($article->view_count) }}x dibaca</span>
                                </span>
                            </div>
                            <h3 class="text-xl font-bold text-white group-hover:text-indigo-300 transition-colors line-clamp-2 leading-snug">
                                <a href="{{ route('articles.show', $article->slug) }}">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            <p class="text-sm text-slate-400 line-clamp-3 leading-relaxed">
                                {{ Str::limit(strip_tags($article->content), 120) }}
                            </p>
                        </div>

                        <div class="pt-2 border-t border-slate-800/80">
                            <a href="{{ route('articles.show', $article->slug) }}" class="inline-flex items-center space-x-2 text-xs font-bold text-indigo-400 hover:text-indigo-300">
                                <span>Baca Selengkapnya</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

<!-- Verified UMKM Showcase -->
<section class="py-16 bg-slate-900/40 border-y border-slate-800/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10">
            <div>
                <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Terverifikasi</span>
                <h2 class="text-3xl font-extrabold text-white tracking-tight">Direktori UMKM Unggulan</h2>
            </div>
            <a href="{{ route('umkms.index') }}" class="text-sm font-semibold text-emerald-400 hover:text-emerald-300 flex items-center space-x-1">
                <span>Jelajahi Direktori UMKM</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        @if($verifiedUmkms->isEmpty())
            <div class="bg-slate-900/60 rounded-2xl p-12 text-center border border-slate-800">
                <p class="text-slate-400">Belum ada UMKM terverifikasi.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($verifiedUmkms as $umkm)
                    <div class="bg-slate-900 rounded-2xl border border-slate-800 hover:border-emerald-500/50 transition-all duration-300 hover:-translate-y-1.5 flex flex-col justify-between p-5 space-y-4">
                        <div class="space-y-3">
                            <div class="relative h-40 rounded-xl overflow-hidden bg-slate-800">
                                <img src="{{ $umkm->banner_path ? (str_starts_with($umkm->banner_path, 'http') ? $umkm->banner_path : asset('storage/' . $umkm->banner_path)) : 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=600&q=80' }}" 
                                     alt="{{ $umkm->business_name }}" 
                                     class="w-full h-full object-cover">
                                @if($umkm->is_verified)
                                    <span class="absolute top-2 right-2 px-2.5 py-1 rounded-md text-[10px] font-black bg-emerald-500 text-slate-950 flex items-center space-x-1 shadow-lg">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                        <span>VERIFIED</span>
                                    </span>
                                @endif
                            </div>

                            <span class="inline-block text-[11px] font-bold text-emerald-400 bg-emerald-500/10 px-2.5 py-0.5 rounded-md">
                                {{ $umkm->category->name }}
                            </span>

                            <h3 class="text-lg font-bold text-white line-clamp-1">
                                <a href="{{ route('umkms.show', $umkm->slug) }}" class="hover:text-emerald-400 transition-colors">
                                    {{ $umkm->business_name }}
                                </a>
                            </h3>

                            <p class="text-xs text-slate-400 line-clamp-2 leading-relaxed">
                                {{ $umkm->description }}
                            </p>
                        </div>

                        <div class="pt-3 border-t border-slate-800 flex items-center justify-between">
                            <span class="text-[11px] text-slate-400 font-medium">Pemilik: {{ $umkm->owner_name }}</span>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->whatsapp_number) }}" target="_blank" class="px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 transition-all flex items-center space-x-1">
                                <span>WhatsApp</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
