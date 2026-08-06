@extends('layouts.app')

@section('title', 'Admin Dashboard - LokalHub')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Admin Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-bold text-amber-400 uppercase tracking-widest">Management Dashboard</span>
            <h1 class="text-3xl font-extrabold text-white tracking-tight">Panel Administrasi LokalHub</h1>
        </div>

        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.articles.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-500 transition-all shadow-lg shadow-indigo-600/30">
                Kelola Berita
            </a>
            <a href="{{ route('admin.umkms.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-950 bg-emerald-400 hover:bg-emerald-300 transition-all shadow-lg shadow-emerald-400/30">
                Kelola UMKM
            </a>
        </div>
    </div>

    <!-- Metrics Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <div class="bg-slate-900 rounded-2xl p-6 border border-slate-800 space-y-2">
            <span class="text-xs font-semibold text-slate-400">Total Berita Terbit</span>
            <p class="text-3xl font-black text-white">{{ number_format($totalArticles) }}</p>
            <span class="text-[11px] text-indigo-400 font-medium">Artikel Terdaftar</span>
        </div>

        <div class="bg-slate-900 rounded-2xl p-6 border border-slate-800 space-y-2">
            <span class="text-xs font-semibold text-slate-400">Total Direktori UMKM</span>
            <p class="text-3xl font-black text-white">{{ number_format($totalUmkms) }}</p>
            <span class="text-[11px] text-emerald-400 font-medium">{{ number_format($verifiedUmkmsCount) }} Terverifikasi</span>
        </div>

        <div class="bg-slate-900 rounded-2xl p-6 border border-slate-800 space-y-2">
            <span class="text-xs font-semibold text-slate-400">Total Pembaca Artikel</span>
            <p class="text-3xl font-black text-white">{{ number_format($totalViews) }}</p>
            <span class="text-[11px] text-amber-400 font-medium">Total Dilihat</span>
        </div>

        <div class="bg-slate-900 rounded-2xl p-6 border border-slate-800 space-y-2">
            <span class="text-xs font-semibold text-slate-400">Arsitektur Logic</span>
            <p class="text-3xl font-black text-emerald-400">100%</p>
            <span class="text-[11px] text-slate-400 font-medium">Service & Request Pattern</span>
        </div>
    </div>

    <!-- Overview Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Articles Table -->
        <div class="bg-slate-900 rounded-2xl border border-slate-800 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">Berita Terkini</h3>
                <a href="{{ route('admin.articles.index') }}" class="text-xs font-bold text-indigo-400 hover:text-indigo-300">Semua Berita &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="text-[11px] font-bold text-slate-400 uppercase bg-slate-950/60 border-b border-slate-800">
                        <tr>
                            <th class="p-3">Judul Berita</th>
                            <th class="p-3">Kategori</th>
                            <th class="p-3">Unggulan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @foreach($recentArticles as $art)
                            <tr>
                                <td class="p-3 font-semibold text-white truncate max-w-xs">{{ $art->title }}</td>
                                <td class="p-3"><span class="px-2 py-0.5 rounded bg-indigo-500/10 text-indigo-400">{{ $art->category->name }}</span></td>
                                <td class="p-3">
                                    @if($art->is_featured)
                                        <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-300">Ya</span>
                                    @else
                                        <span class="text-slate-500">Tidak</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent UMKMs Table -->
        <div class="bg-slate-900 rounded-2xl border border-slate-800 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">UMKM Terkini</h3>
                <a href="{{ route('admin.umkms.index') }}" class="text-xs font-bold text-emerald-400 hover:text-emerald-300">Semua UMKM &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="text-[11px] font-bold text-slate-400 uppercase bg-slate-950/60 border-b border-slate-800">
                        <tr>
                            <th class="p-3">Nama Bisnis</th>
                            <th class="p-3">Pemilik</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @foreach($recentUmkms as $u)
                            <tr>
                                <td class="p-3 font-semibold text-white truncate max-w-xs">{{ $u->business_name }}</td>
                                <td class="p-3">{{ $u->owner_name }}</td>
                                <td class="p-3">
                                    @if($u->is_verified)
                                        <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300">Verified</span>
                                    @else
                                        <span class="text-slate-500">Regular</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
