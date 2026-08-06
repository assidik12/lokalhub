@extends('layouts.app')

@section('title', $article->title . ' - LokalHub')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <nav class="flex items-center space-x-2 text-xs text-slate-400 mb-6">
        <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
        <span>/</span>
        <a href="{{ route('articles.index') }}" class="hover:text-white">Berita</a>
        <span>/</span>
        <span class="text-indigo-400 font-medium truncate max-w-xs">{{ $article->title }}</span>
    </nav>

    <!-- Header -->
    <div class="space-y-4 mb-8">
        <div class="flex items-center space-x-3">
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-600/30 text-indigo-300 border border-indigo-500/40">
                {{ $article->category->name }}
            </span>
            <span class="text-xs text-slate-400">&bull;</span>
            <span class="text-xs text-slate-400">{{ $article->created_at->format('d F Y - H:i') }} WIB</span>
            <span class="text-xs text-slate-400">&bull;</span>
            <span class="text-xs text-slate-400 font-medium">{{ number_format($article->view_count) }} Kali Dibaca</span>
        </div>

        <h1 class="text-3xl sm:text-4xl font-black text-white tracking-tight leading-tight">
            {{ $article->title }}
        </h1>
    </div>

    <!-- Featured Image -->
    <div class="rounded-2xl overflow-hidden bg-slate-900 border border-slate-800 mb-10 h-96">
        <img src="{{ $article->image_path ? (str_starts_with($article->image_path, 'http') ? $article->image_path : asset('storage/' . $article->image_path)) : 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1200&q=80' }}" 
             alt="{{ $article->title }}" 
             class="w-full h-full object-cover">
    </div>

    <!-- Article Content -->
    <div class="prose prose-invert max-w-none text-slate-300 leading-relaxed text-base space-y-6">
        {!! nl2br(e($article->content)) !!}
    </div>

    <!-- Related Articles -->
    @if(isset($relatedArticles) && $relatedArticles->count() > 1)
        <div class="mt-16 pt-12 border-t border-slate-800">
            <h3 class="text-xl font-bold text-white mb-6">Berita Terkait Lainnya</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @foreach($relatedArticles as $item)
                    @if($item->id !== $article->id)
                        <a href="{{ route('articles.show', $item->slug) }}" class="p-4 rounded-xl bg-slate-900 border border-slate-800 hover:border-indigo-500/40 transition-all flex items-center space-x-4 group">
                            <div class="w-16 h-16 rounded-lg overflow-hidden bg-slate-800 flex-shrink-0">
                                <img src="{{ $item->image_path ? (str_starts_with($item->image_path, 'http') ? $item->image_path : asset('storage/' . $item->image_path)) : 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=300&q=80' }}" 
                                     alt="{{ $item->title }}" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-indigo-400 uppercase tracking-wider">{{ $item->category->name }}</span>
                                <h4 class="text-sm font-bold text-white group-hover:text-indigo-300 transition-colors line-clamp-2">{{ $item->title }}</h4>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
