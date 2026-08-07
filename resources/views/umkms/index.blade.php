@extends('layouts.app')

@section('title', 'Direktori Bisnis UMKM - LokalHub')

@section('content')
<div class="w-full max-w-container-max mx-auto px-gutter pb-stack-lg pt-stack-md">
    <div class="flex flex-col md:flex-row gap-stack-lg">
        <!-- Sidebar Filters -->
        <aside class="w-full md:w-1/4 shrink-0 flex flex-col gap-stack-md sticky top-24 self-start">
            <form method="GET" action="{{ route('umkms.index') }}" class="bg-surface-container-lowest p-stack-sm rounded-xl shadow-sm border border-surface-variant/60 space-y-4">
                <!-- Search Box -->
                <div class="relative w-full">
                    <input name="search" 
                           type="text" 
                           value="{{ $search }}" 
                           placeholder="Cari nama UMKM..." 
                           class="w-full bg-surface-container py-3 pl-10 pr-4 rounded-full font-body-md text-xs text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 border-none placeholder:text-on-surface-variant/50"/>
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant/50 text-[18px]">search</span>
                </div>

                <!-- Categories List -->
                <div class="space-y-2">
                    <h3 class="font-label-md text-xs font-bold text-primary uppercase tracking-wider mb-2">Kategori Bisnis</h3>
                    <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1">
                        <label class="flex items-center gap-2 cursor-pointer text-xs text-on-surface-variant hover:text-on-surface">
                            <input type="radio" name="category" value="" {{ !$categorySlug ? 'checked' : '' }} onchange="this.form.submit()" class="text-primary focus:ring-primary/20">
                            <span>Semua Kategori</span>
                        </label>
                        @foreach($categories as $cat)
                            <label class="flex items-center gap-2 cursor-pointer text-xs text-on-surface-variant hover:text-on-surface">
                                <input type="radio" name="category" value="{{ $cat->slug }}" {{ $categorySlug === $cat->slug ? 'checked' : '' }} onchange="this.form.submit()" class="text-primary focus:ring-primary/20">
                                <span>{{ $cat->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Actions -->
                <div class="pt-2 flex gap-2">
                    <button type="submit" class="w-full bg-primary text-on-primary py-2.5 rounded-lg font-label-md text-xs font-bold hover:bg-primary-container transition-colors shadow-sm">
                        Terapkan Filter
                    </button>
                    @if($categorySlug || $search)
                        <a href="{{ route('umkms.index') }}" class="px-3 py-2.5 bg-surface-container text-on-surface-variant hover:bg-surface-container-highest rounded-lg text-xs font-bold transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <!-- Registration CTA Banner -->
            <div class="bg-primary/5 p-stack-sm rounded-xl border border-primary/10 relative overflow-hidden">
                <div class="absolute -right-8 -top-8 w-24 h-24 bg-primary/10 rounded-full blur-xl"></div>
                <h4 class="font-headline-md text-base font-bold text-primary mb-1 relative z-10">Daftarkan UMKM Anda</h4>
                <p class="font-body-md text-xs text-on-surface-variant mb-3 relative z-10">Tingkatkan visibilitas bisnis Anda di portal regional LokalHub.</p>
                <a href="https://wa.me/6281234567890?text=Halo%20Admin%20LokalHub,%20saya%20ingin%20mendaftarkan%20usaha%20UMKM%20saya" target="_blank" class="inline-block w-full text-center bg-primary text-on-primary py-2.5 rounded-lg font-label-md text-xs font-bold hover:shadow-md transition-all relative z-10">
                    Mulai Pendaftaran
                </a>
            </div>
        </aside>

        <!-- Main UMKM Grid -->
        <main class="w-full md:w-3/4 flex flex-col">
            <div class="flex items-center justify-between mb-stack-md">
                <div>
                    <span class="text-xs font-bold text-umkm-growth uppercase tracking-wider">Pemberdayaan Ekonomi Lokal</span>
                    <h1 class="font-headline-lg text-2xl sm:text-headline-lg text-on-surface font-bold">Direktori Bisnis UMKM</h1>
                </div>
                <p class="font-body-md text-xs text-on-surface-variant font-semibold">
                    <span>{{ $umkms->total() }}</span> Bisnis Ditemukan
                </p>
            </div>

            @if($umkms->isEmpty())
                <div class="bg-surface-container-lowest rounded-xl p-12 text-center border border-surface-variant/60 my-4">
                    <span class="material-symbols-outlined text-[54px] text-outline mb-2">storefront</span>
                    <h3 class="font-headline-md text-lg font-bold text-on-surface mb-1">Tidak Ada UMKM Ditemukan</h3>
                    <p class="font-body-md text-xs text-on-surface-variant">Coba sesuaikan kata kunci pencarian atau filter untuk menemukan UMKM yang Anda cari.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="umkm-grid">
                    @foreach($umkms as $umkm)
                        <article class="umkm-item bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-shadow overflow-hidden flex flex-col h-full border border-surface-variant/60">
                            <div class="relative w-full h-44">
                                <div class="w-full h-full bg-cover bg-center" 
                                     style="background-image: url('{{ $umkm->banner_path ? (str_starts_with($umkm->banner_path, 'http') ? $umkm->banner_path : asset('storage/' . $umkm->banner_path)) : 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=600&q=80' }}')">
                                </div>
                                @if($umkm->is_verified)
                                    <div class="absolute top-3 left-3 bg-verified-badge text-on-surface px-2.5 py-1 rounded-full flex items-center gap-1 shadow-sm backdrop-blur-sm bg-opacity-95">
                                        <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">verified</span>
                                        <span class="font-label-sm text-[11px] font-bold">Terverifikasi</span>
                                    </div>
                                @endif
                            </div>
                            <div class="p-5 flex flex-col flex-grow justify-between space-y-4">
                                <div>
                                    <div class="flex items-start justify-between gap-2 mb-1.5">
                                        <h2 class="font-headline-md text-base font-bold text-on-surface leading-snug line-clamp-1">
                                            <a href="{{ route('umkms.show', $umkm->slug) }}" class="hover:text-primary transition-colors">
                                                {{ $umkm->business_name }}
                                            </a>
                                        </h2>
                                    </div>
                                    <span class="inline-block bg-surface-container px-2 py-0.5 rounded text-[10px] font-label-sm text-on-surface-variant uppercase tracking-wide mb-2 font-semibold">
                                        {{ $umkm->category->name }}
                                    </span>
                                    <p class="font-body-md text-xs text-on-surface-variant line-clamp-2">
                                        {{ $umkm->description }}
                                    </p>
                                </div>
                                <div class="space-y-3 pt-3 border-t border-surface-variant/50">
                                    <div class="flex items-center gap-1 text-on-surface-variant font-label-sm text-xs truncate">
                                        <span class="material-symbols-outlined text-[16px] text-outline">location_on</span>
                                        <span class="truncate">{{ $umkm->address }}</span>
                                    </div>
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->whatsapp_number) }}" 
                                       target="_blank" 
                                       class="w-full bg-umkm-growth hover:bg-umkm-growth/90 text-on-secondary py-2.5 rounded-lg flex items-center justify-center gap-2 transition-colors text-xs font-bold shadow-sm">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"></path></svg>
                                        <span class="font-label-md text-xs">Hubungi WA</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-stack-md flex justify-center">
                    {{ $umkms->appends(request()->query())->links() }}
                </div>
            @endif
        </main>
    </div>
</div>
@endsection
