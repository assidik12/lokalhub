@extends('layouts.app')

@section('title', $article->title . ' - LokalHub')

@section('content')
<div class="max-w-4xl mx-auto px-gutter py-stack-lg">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-on-surface-variant mb-6">
        <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
        <span>/</span>
        <a href="{{ route('articles.index') }}" class="hover:text-primary transition-colors">Berita</a>
        <span>/</span>
        <span class="text-primary font-semibold truncate max-w-xs">{{ $article->title }}</span>
    </nav>

    <!-- Header Meta -->
    <div class="space-y-3 mb-8">
        <div class="flex items-center gap-3">
            <span class="bg-news-vibrant text-on-primary px-3 py-1 rounded-sm font-label-sm text-xs font-bold uppercase">
                {{ $article->category->name }}
            </span>
            <span class="text-xs text-on-surface-variant flex items-center gap-1">
                <span class="material-symbols-outlined text-sm">calendar_today</span>
                {{ $article->created_at->format('d F Y - H:i') }} WIB
            </span>
            <span class="text-xs text-on-surface-variant flex items-center gap-1">
                <span class="material-symbols-outlined text-sm">visibility</span>
                {{ number_format($article->view_count) }} Kali Dibaca
            </span>
        </div>

        <h1 class="font-headline-xl text-3xl sm:text-headline-xl text-on-surface leading-tight font-bold">
            {{ $article->title }}
        </h1>
    </div>

    <!-- Featured Image -->
    <div class="rounded-xl overflow-hidden bg-surface-container shadow-md mb-10 h-[360px] sm:h-[420px] border border-surface-variant/50">
        <img src="{{ $article->image_path ? (str_starts_with($article->image_path, 'http') ? $article->image_path : asset('storage/' . $article->image_path)) : 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1200&q=80' }}" 
             alt="{{ $article->title }}" 
             class="w-full h-full object-cover">
    </div>

    <!-- Article Content -->
    <div class="bg-surface-container-lowest rounded-xl p-8 shadow-sm border border-surface-variant/50 mb-12">
        <div class="prose max-w-none text-on-surface leading-relaxed text-base space-y-6">
            {!! nl2br(e($article->content)) !!}
        </div>
    </div>

    <!-- Related Articles -->
    @if(isset($relatedArticles) && $relatedArticles->count() > 1)
        <div class="pt-8 border-t border-surface-variant">
            <h3 class="font-headline-md text-xl font-bold text-on-surface mb-6">Berita Terkait</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @foreach($relatedArticles as $item)
                    @if($item->id !== $article->id)
                        <a href="{{ route('articles.show', $item->slug) }}" class="p-4 rounded-xl bg-surface-container-lowest border border-surface-variant/60 hover:border-primary/50 shadow-sm transition-all flex items-center gap-4 group">
                            <div class="w-20 h-20 rounded-lg overflow-hidden bg-surface-container flex-shrink-0">
                                <img src="{{ $item->image_path ? (str_starts_with($item->image_path, 'http') ? $item->image_path : asset('storage/' . $item->image_path)) : 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=300&q=80' }}" 
                                     alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            </div>
                            <div class="space-y-1">
                                <span class="text-[10px] font-bold text-news-vibrant uppercase tracking-wider">{{ $item->category->name }}</span>
                                <h4 class="font-body-md text-xs font-bold text-on-surface group-hover:text-primary transition-colors line-clamp-2 leading-snug">{{ $item->title }}</h4>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
