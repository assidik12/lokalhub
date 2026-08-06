@extends('layouts.app')

@section('title', 'Direktori Bisnis UMKM Lokal - LokalHub')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12" x-data="{ search: '{{ $search ?? '' }}', category: '{{ $categorySlug ?? '' }}' }">
    <div class="mb-10 text-center max-w-2xl mx-auto space-y-3">
        <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Pemberdayaan Ekonomi Lokal</span>
        <h1 class="text-4xl font-extrabold text-white tracking-tight">Direktori Bisnis & Produk UMKM</h1>
        <p class="text-slate-400 text-sm">Temukan usaha lokal terbaik di daerah Anda. Terhubung langsung melalui WhatsApp pemilik usaha.</p>
    </div>

    <!-- Search Bar & Filters Form -->
    <form method="GET" action="{{ route('umkms.index') }}" class="max-w-3xl mx-auto mb-10">
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <input type="text" 
                       name="search" 
                       x-model="search" 
                       placeholder="Cari nama bisnis, produk, atau alamat..." 
                       value="{{ $search }}" 
                       class="w-full px-5 py-3.5 pl-12 rounded-xl bg-slate-900 border border-slate-800 text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 text-sm transition-all shadow-inner">
                <svg class="w-5 h-5 text-slate-500 absolute left-4 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <select name="category" class="px-4 py-3.5 rounded-xl bg-slate-900 border border-slate-800 text-slate-300 text-sm focus:outline-none focus:border-emerald-500">
                <option value="">Semua Kategori UMKM</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" {{ $categorySlug === $cat->slug ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="px-7 py-3.5 rounded-xl text-sm font-bold text-slate-950 bg-emerald-400 hover:bg-emerald-300 transition-all shadow-lg shadow-emerald-400/20 flex items-center justify-center space-x-2">
                <span>Cari</span>
            </button>
        </div>
    </form>

    <!-- Category Pills -->
    <div class="flex flex-wrap items-center justify-center gap-2 mb-12">
        <a href="{{ route('umkms.index') }}" 
           class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ !$categorySlug ? 'bg-emerald-500 text-slate-950 shadow-lg shadow-emerald-500/20' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }}">
            Semua
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('umkms.index', ['category' => $cat->slug, 'search' => $search]) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $categorySlug === $cat->slug ? 'bg-emerald-500 text-slate-950 shadow-lg shadow-emerald-500/20' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>

    <!-- UMKM Grid -->
    @if($umkms->isEmpty())
        <div class="bg-slate-900/60 rounded-2xl p-16 text-center border border-slate-800 max-w-md mx-auto">
            <p class="text-slate-400 font-medium">Tidak ada UMKM ditemukan sesuai pencarian Anda.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($umkms as $umkm)
                <div class="bg-slate-900 rounded-2xl border border-slate-800 hover:border-emerald-500/50 transition-all duration-300 hover:-translate-y-1.5 flex flex-col justify-between p-6 space-y-4">
                    <div class="space-y-3">
                        <div class="relative h-48 rounded-xl overflow-hidden bg-slate-800">
                            <img src="{{ $umkm->banner_path ? (str_starts_with($umkm->banner_path, 'http') ? $umkm->banner_path : asset('storage/' . $umkm->banner_path)) : 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=600&q=80' }}" 
                                 alt="{{ $umkm->business_name }}" 
                                 class="w-full h-full object-cover">
                            @if($umkm->is_verified)
                                <span class="absolute top-3 right-3 px-3 py-1 rounded-md text-[10px] font-black bg-emerald-500 text-slate-950 flex items-center space-x-1 shadow-lg">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    <span>VERIFIED</span>
                                </span>
                            @endif
                        </div>

                        <span class="inline-block text-[11px] font-bold text-emerald-400 bg-emerald-500/10 px-3 py-1 rounded-md">
                            {{ $umkm->category->name }}
                        </span>

                        <h2 class="text-xl font-bold text-white line-clamp-1">
                            <a href="{{ route('umkms.show', $umkm->slug) }}" class="hover:text-emerald-400 transition-colors">
                                {{ $umkm->business_name }}
                            </a>
                        </h2>

                        <p class="text-xs text-slate-400 line-clamp-3 leading-relaxed">
                            {{ $umkm->description }}
                        </p>

                        <div class="text-xs text-slate-500 flex items-center space-x-1">
                            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="truncate">{{ $umkm->address }}</span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-800 flex items-center justify-between">
                        <div class="text-xs">
                            <span class="block text-slate-500">Pemilik Usaha</span>
                            <span class="font-bold text-white">{{ $umkm->owner_name }}</span>
                        </div>
                        
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->whatsapp_number) }}" target="_blank" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-950 bg-emerald-400 hover:bg-emerald-300 transition-all flex items-center space-x-1.5 shadow-md shadow-emerald-400/20">
                            <span>Chat WhatsApp</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $umkms->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
