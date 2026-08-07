@extends('layouts.app')

@section('title', 'Dashboard Admin - LokalHub')

@section('content')
<div class="max-w-container-max mx-auto px-gutter py-stack-md space-y-stack-lg">
    <!-- Header Title -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-surface-variant pb-stack-sm">
        <div>
            <h1 class="font-headline-lg text-2xl sm:text-headline-lg font-bold text-on-surface">Dashboard Overview</h1>
            <p class="text-body-md text-xs text-on-surface-variant">Ringkasan performa publikasi berita dan direktori UMKM lokal.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.articles.index') }}" class="px-4 py-2 rounded-lg bg-primary text-on-primary text-xs font-bold hover:bg-primary-container transition-colors shadow-sm flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">article</span> Kelola Berita
            </a>
            <a href="{{ route('admin.umkms.index') }}" class="px-4 py-2 rounded-lg bg-secondary text-on-secondary text-xs font-bold hover:bg-on-secondary-fixed-variant transition-colors shadow-sm flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">storefront</span> Kelola UMKM
            </a>
        </div>
    </div>

    <!-- Stat Metrics -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Card 1: Total Berita -->
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group border border-surface-variant/50">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-primary-fixed rounded-full blur-2xl opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-start justify-between relative z-10">
                <div>
                    <p class="text-label-sm text-xs text-on-surface-variant uppercase tracking-wider mb-1 font-semibold">Total Berita</p>
                    <h3 class="font-headline-xl text-3xl font-bold text-on-surface">{{ number_format($totalArticles) }}</h3>
                    <p class="text-label-sm text-xs text-umkm-growth mt-2 flex items-center gap-1 font-semibold">
                        <span class="material-symbols-outlined text-[14px]">arrow_upward</span> Aktif Terpublikasi
                    </p>
                </div>
                <div class="w-12 h-12 rounded-full bg-primary-fixed-dim flex items-center justify-center text-on-primary-fixed">
                    <span class="material-symbols-outlined text-[24px]">article</span>
                </div>
            </div>
        </div>

        <!-- Card 2: UMKM Aktif -->
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group border border-surface-variant/50">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-tertiary-fixed rounded-full blur-2xl opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-start justify-between relative z-10">
                <div>
                    <p class="text-label-sm text-xs text-on-surface-variant uppercase tracking-wider mb-1 font-semibold">UMKM Aktif</p>
                    <h3 class="font-headline-xl text-3xl font-bold text-on-surface">{{ number_format($totalUmkms) }}</h3>
                    <p class="text-label-sm text-xs text-umkm-growth mt-2 flex items-center gap-1 font-semibold">
                        <span class="material-symbols-outlined text-[14px]">verified</span> {{ number_format($verifiedUmkmsCount ?? $verifiedUmkms ?? 0) }} Terverifikasi
                    </p>
                </div>
                <div class="w-12 h-12 rounded-full bg-tertiary-fixed-dim flex items-center justify-center text-on-tertiary-fixed-variant">
                    <span class="material-symbols-outlined text-[24px]">storefront</span>
                </div>
            </div>
        </div>

        <!-- Card 3: Total Views -->
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group border border-surface-variant/50">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-secondary-fixed rounded-full blur-2xl opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-start justify-between relative z-10">
                <div>
                    <p class="text-label-sm text-xs text-on-surface-variant uppercase tracking-wider mb-1 font-semibold">Total Pembaca</p>
                    <h3 class="font-headline-xl text-3xl font-bold text-on-surface">{{ number_format($totalViews) }}</h3>
                    <p class="text-label-sm text-xs text-on-surface-variant mt-2 flex items-center gap-1 font-semibold">
                        <span class="material-symbols-outlined text-[14px]">visibility</span> Tayangan Berita
                    </p>
                </div>
                <div class="w-12 h-12 rounded-full bg-secondary-fixed-dim flex items-center justify-center text-on-secondary-fixed">
                    <span class="material-symbols-outlined text-[24px]">visibility</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Data Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Articles -->
        <section class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-variant/50 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-headline-md text-base font-bold text-on-surface">Berita Terbaru</h2>
                    <p class="text-xs text-on-surface-variant">Publikasi berita regional terkini.</p>
                </div>
                <a href="{{ route('admin.articles.index') }}" class="text-xs font-bold text-primary hover:underline">Kelola Semua &rarr;</a>
            </div>

            <div class="divide-y divide-surface-variant/50">
                @foreach($recentArticles as $art)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <h4 class="text-xs font-bold text-on-surface truncate">{{ $art->title }}</h4>
                            <span class="text-[10px] text-on-surface-variant">{{ $art->category->name }} &bull; {{ $art->created_at->format('d M Y') }}</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-secondary-fixed text-on-secondary-fixed-variant shrink-0">
                            Published
                        </span>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Recent UMKMs -->
        <section class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-variant/50 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-headline-md text-base font-bold text-on-surface">UMKM Terbaru</h2>
                    <p class="text-xs text-on-surface-variant">Pendaftaran pelaku usaha baru.</p>
                </div>
                <a href="{{ route('admin.umkms.index') }}" class="text-xs font-bold text-primary hover:underline">Kelola Semua &rarr;</a>
            </div>

            <div class="divide-y divide-surface-variant/50">
                @foreach($recentUmkms as $u)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <h4 class="text-xs font-bold text-on-surface truncate">{{ $u->business_name }}</h4>
                            <span class="text-[10px] text-on-surface-variant">{{ $u->owner_name }} &bull; {{ $u->category->name }}</span>
                        </div>
                        @if($u->is_verified)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-verified-badge text-on-surface shrink-0">
                                Verified
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-surface-container text-on-surface-variant shrink-0">
                                Unverified
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <!-- Analytics & Admin Profile Widgets -->
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Visitor Stats Chart Widget -->
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-surface-variant/50 h-64 flex flex-col justify-between">
            <h3 class="font-headline-md text-base font-bold text-on-surface mb-2">Statistik Pengunjung</h3>
            <div class="flex-1 w-full bg-surface-container-low rounded-lg flex items-center justify-center relative overflow-hidden group p-4 border border-surface-variant/40">
                <svg class="w-full h-full text-surface-variant absolute inset-0" preserveAspectRatio="none" viewBox="0 0 100 100">
                    <path class="opacity-20 text-primary" d="M0 100 L 20 80 L 40 90 L 60 40 L 80 60 L 100 20 L 100 100 Z" fill="currentColor"></path>
                    <path class="transition-all duration-300" d="M0 100 L 20 80 L 40 90 L 60 40 L 80 60 L 100 20" fill="none" stroke="#00355f" stroke-width="2.5"></path>
                </svg>
                <div class="absolute bottom-3 left-3 bg-surface-container-lowest/90 backdrop-blur px-3 py-1 rounded-md text-xs font-bold shadow-sm border border-surface-variant text-umkm-growth flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">trending_up</span> +15% dari minggu lalu
                </div>
            </div>
        </div>

        <!-- Active Admin Profile Widget -->
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-surface-variant/50 h-64 flex flex-col justify-between relative overflow-hidden">
            <div class="flex items-center justify-between border-b border-surface-variant/40 pb-3">
                <h3 class="font-headline-md text-base font-bold text-on-surface">Profil Admin Aktif</h3>
                <span class="px-2.5 py-1 bg-secondary/10 text-secondary rounded-full text-[11px] font-bold">Role: Admin</span>
            </div>
            <div class="flex items-center gap-4 py-2">
                <div class="w-14 h-14 rounded-full bg-primary flex items-center justify-center text-on-primary font-bold text-xl shadow-md border-2 border-surface-container-lowest">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                </div>
                <div>
                    <h4 class="font-headline-md text-base font-bold text-on-surface">{{ auth()->user()->name ?? 'Admin Lokal' }}</h4>
                    <p class="text-xs text-on-surface-variant">{{ auth()->user()->email ?? 'admin@lokalhub.id' }}</p>
                </div>
            </div>
            <div class="pt-3 border-t border-surface-variant/40 flex items-center justify-between text-xs text-on-surface-variant">
                <span>Terakhir login: Hari ini</span>
                <span class="font-semibold text-primary">Sistem v2.4.1</span>
            </div>
        </div>
    </section>
</div>
@endsection
