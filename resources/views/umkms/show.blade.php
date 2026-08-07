@extends('layouts.app')

@section('title', $umkm->business_name . ' - LokalHub')

@section('content')
<div class="max-w-4xl mx-auto px-gutter py-stack-lg space-y-stack-md">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-on-surface-variant mb-4">
        <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
        <span>/</span>
        <a href="{{ route('umkms.index') }}" class="hover:text-primary transition-colors">Direktori UMKM</a>
        <span>/</span>
        <span class="text-primary font-semibold truncate max-w-xs">{{ $umkm->business_name }}</span>
    </nav>

    <!-- Banner Image -->
    <div class="relative rounded-xl overflow-hidden bg-surface-container shadow-md h-72 sm:h-96 border border-surface-variant/50">
        <img src="{{ $umkm->banner_path ? (str_starts_with($umkm->banner_path, 'http') ? $umkm->banner_path : asset('storage/' . $umkm->banner_path)) : 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1200&q=80' }}" 
             alt="{{ $umkm->business_name }}" 
             class="w-full h-full object-cover">
        
        @if($umkm->is_verified)
            <div class="absolute top-4 right-4 px-3.5 py-1.5 rounded-full font-bold text-xs bg-verified-badge text-on-surface flex items-center gap-1.5 shadow-md">
                <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">verified</span>
                <span>TERVERIFIKASI LOKALHUB</span>
            </div>
        @endif
    </div>

    <!-- Header Details Card -->
    <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/60 p-6 sm:p-8 space-y-6 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="inline-block text-xs font-bold text-on-surface-variant bg-surface-container px-3 py-1 rounded mb-2 uppercase tracking-wide">
                    {{ $umkm->category->name }}
                </span>
                <h1 class="font-headline-lg text-2xl sm:text-headline-lg font-bold text-on-surface leading-tight">
                    {{ $umkm->business_name }}
                </h1>
                <p class="text-xs text-on-surface-variant mt-1.5">Pemilik Usaha: <span class="text-on-surface font-semibold">{{ $umkm->owner_name }}</span></p>
            </div>

            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->whatsapp_number) }}?text=Halo%20{{ urlencode($umkm->owner_name) }},%20saya%20tertarik%20dengan%20produk%20{{ urlencode($umkm->business_name) }}%20di%20LokalHub" 
               target="_blank" 
               class="px-6 py-3.5 rounded-lg text-xs font-bold text-on-secondary bg-umkm-growth hover:bg-umkm-growth/90 shadow-md transition-all flex items-center justify-center gap-2 whitespace-nowrap">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"></path></svg>
                <span>Hubungi via WhatsApp</span>
            </a>
        </div>

        <div class="pt-6 border-t border-surface-variant/50 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded-lg bg-surface-container-low border border-surface-variant/40 space-y-1">
                <span class="text-[11px] font-bold text-on-surface-variant uppercase tracking-wider block">Kontak WhatsApp</span>
                <p class="text-xs font-bold text-on-surface">{{ $umkm->whatsapp_number }}</p>
            </div>

            <div class="p-4 rounded-lg bg-surface-container-low border border-surface-variant/40 space-y-1">
                <span class="text-[11px] font-bold text-on-surface-variant uppercase tracking-wider block">Alamat Usaha</span>
                <p class="text-xs font-bold text-on-surface">{{ $umkm->address }}</p>
            </div>
        </div>
    </div>

    <!-- Description Card -->
    <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/60 p-6 sm:p-8 space-y-3 shadow-sm">
        <h3 class="font-headline-md text-base font-bold text-on-surface">Deskripsi Usaha & Profil Produk</h3>
        <p class="font-body-md text-xs text-on-surface-variant leading-relaxed">
            {!! nl2br(e($umkm->description)) !!}
        </p>
    </div>
</div>
@endsection
