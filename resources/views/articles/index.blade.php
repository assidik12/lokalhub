@extends('layouts.app')

@section('title', 'Portal Berita Daerah - LokalHub')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-10 text-center max-w-2xl mx-auto space-y-3">
        <span class="text-xs font-bold text-indigo-400 uppercase tracking-widest">Kabar Terkini</span>
        <h1 class="text-4xl font-extrabold text-white tracking-tight">Portal Berita & Pengumuman Daerah</h1>
        <p class="text-slate-400 text-sm">Informasi terpercaya mengenai pembangunan, kebijakan pemerintah, dan kegiatan kemasyarakatan.</p>
    </div>

    <!-- Category Pills Filter -->
    <div class="flex flex-wrap items-center justify-center gap-2 mb-12">
        <a href="{{ route('articles.index') }}" 
           class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ !$categorySlug ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }}">
            Semua Kategori
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('articles.index', ['category' => $cat->slug]) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $categorySlug === $cat->slug ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>

    <!-- Articles Grid -->
    @if($articles->isEmpty())
        <div class="bg-slate-900/60 rounded-2xl p-16 text-center border border-slate-800 max-w-md mx-auto">
            <p class="text-slate-400 font-medium">Tidak ada berita ditemukan untuk kategori ini.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($articles as $article)
                <article class="bg-slate-900/70 rounded-2xl overflow-hidden border border-slate-800 hover:border-indigo-500/50 transition-all duration-300 hover:-translate-y-1.5 flex flex-col justify-between group">
                    <div>
                        <div class="relative h-48 overflow-hidden bg-slate-800">
                            <img src="{{ $article->image_path ? (str_starts_with($article->image_path, 'http') ? $article->image_path : asset('storage/' . $article->image_path)) : 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=800&q=80' }}" 
                                 alt="{{ $article->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[11px] font-bold bg-indigo-600/90 text-white backdrop-blur-md">
                                {{ $article->category->name }}
                            </span>
                        </div>

                        <div class="p-6 space-y-3">
                            <div class="flex items-center space-x-2 text-xs text-slate-400">
                                <span>{{ $article->created_at->format('d M Y') }}</span>
                                <span>&bull;</span>
                                <span>{{ number_format($article->view_count) }}x dibaca</span>
                            </div>
                            <h2 class="text-lg font-bold text-white group-hover:text-indigo-300 transition-colors line-clamp-2 leading-snug">
                                <a href="{{ route('articles.show', $article->slug) }}">
                                    {{ $article->title }}
                                </a>
                            </h2>
                            <p class="text-xs text-slate-400 line-clamp-3 leading-relaxed">
                                {{ Str::limit(strip_tags($article->content), 120) }}
                            </p>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-2">
                        <a href="{{ route('articles.show', $article->slug) }}" class="inline-flex items-center space-x-2 text-xs font-bold text-indigo-400 hover:text-indigo-300">
                            <span>Baca Selengkapnya</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $articles->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
