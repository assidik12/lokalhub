@extends('layouts.app')

@section('title', $umkm->business_name . ' - LokalHub')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <nav class="flex items-center space-x-2 text-xs text-slate-400 mb-6">
        <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
        <span>/</span>
        <a href="{{ route('umkms.index') }}" class="hover:text-white">Direktori UMKM</a>
        <span>/</span>
        <span class="text-emerald-400 font-medium truncate max-w-xs">{{ $umkm->business_name }}</span>
    </nav>

    <!-- Banner -->
    <div class="relative rounded-2xl overflow-hidden bg-slate-900 border border-slate-800 mb-8 h-80">
        <img src="{{ $umkm->banner_path ? (str_starts_with($umkm->banner_path, 'http') ? $umkm->banner_path : asset('storage/' . $umkm->banner_path)) : 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1200&q=80' }}" 
             alt="{{ $umkm->business_name }}" 
             class="w-full h-full object-cover">
        
        @if($umkm->is_verified)
            <div class="absolute top-4 right-4 px-4 py-1.5 rounded-lg font-black text-xs bg-emerald-500 text-slate-950 flex items-center space-x-1.5 shadow-xl">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <span>UMKM TERVERIFIKASI</span>
            </div>
        @endif
    </div>

    <!-- Header Details -->
    <div class="bg-slate-900 rounded-2xl border border-slate-800 p-8 mb-8 space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="inline-block text-xs font-bold text-emerald-400 bg-emerald-500/10 px-3 py-1 rounded-md mb-2">
                    {{ $umkm->category->name }}
                </span>
                <h1 class="text-3xl font-extrabold text-white tracking-tight">
                    {{ $umkm->business_name }}
                </h1>
                <p class="text-sm text-slate-400 mt-1">Pemilik Usaha: <span class="text-white font-semibold">{{ $umkm->owner_name }}</span></p>
            </div>

            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->whatsapp_number) }}?text=Halo%20{{ urlencode($umkm->owner_name) }},%20saya%20tertarik%20dengan%20produk%20{{ urlencode($umkm->business_name) }}%20di%20LokalHub" 
               target="_blank" 
               class="px-6 py-3.5 rounded-xl text-sm font-extrabold text-slate-950 bg-emerald-400 hover:bg-emerald-300 shadow-xl shadow-emerald-400/20 transition-all flex items-center justify-center space-x-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                <span>Hubungi via WhatsApp</span>
            </a>
        </div>

        <div class="pt-6 border-t border-slate-800 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded-xl bg-slate-950/60 border border-slate-800 space-y-1">
                <span class="text-xs font-semibold text-slate-500">Nomor Kontak WhatsApp</span>
                <p class="text-sm font-bold text-white">{{ $umkm->whatsapp_number }}</p>
            </div>

            <div class="p-4 rounded-xl bg-slate-950/60 border border-slate-800 space-y-1">
                <span class="text-xs font-semibold text-slate-500">Alamat Usaha</span>
                <p class="text-sm font-bold text-white">{{ $umkm->address }}</p>
            </div>
        </div>
    </div>

    <!-- Description -->
    <div class="bg-slate-900 rounded-2xl border border-slate-800 p-8 space-y-4">
        <h3 class="text-lg font-bold text-white">Deskripsi Usaha & Profil Produk</h3>
        <p class="text-slate-300 leading-relaxed text-sm">
            {!! nl2br(e($umkm->description)) !!}
        </p>
    </div>
</div>
@endsection
