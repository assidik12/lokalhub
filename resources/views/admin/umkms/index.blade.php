@extends('layouts.app')

@section('title', 'Kelola UMKM - Admin Panel')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12" x-data="{ openCreateModal: false }">
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 text-sm font-semibold flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="flex items-center justify-between mb-8">
        <div>
            <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Direktori Bisnis</span>
            <h1 class="text-3xl font-extrabold text-white tracking-tight">Manajemen Profil UMKM</h1>
        </div>

        <button @click="openCreateModal = true" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-950 bg-emerald-400 hover:bg-emerald-300 shadow-lg shadow-emerald-400/30 transition-all">
            + Tambah UMKM Baru
        </button>
    </div>

    <!-- Table -->
    <div class="bg-slate-900 rounded-2xl border border-slate-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="text-xs font-bold text-slate-400 uppercase bg-slate-950/80 border-b border-slate-800">
                    <tr>
                        <th class="p-4">Banner</th>
                        <th class="p-4">Nama Bisnis</th>
                        <th class="p-4">Pemilik</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">WhatsApp</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @foreach($umkms as $umkm)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="p-4">
                                <img src="{{ $umkm->banner_path ? (str_starts_with($umkm->banner_path, 'http') ? $umkm->banner_path : asset('storage/' . $umkm->banner_path)) : 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=150&q=80' }}" 
                                     alt="" class="w-12 h-12 rounded-lg object-cover bg-slate-800">
                            </td>
                            <td class="p-4 font-bold text-white max-w-xs truncate">{{ $umkm->business_name }}</td>
                            <td class="p-4 font-semibold text-xs">{{ $umkm->owner_name }}</td>
                            <td class="p-4"><span class="px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-500/10 text-emerald-400">{{ $umkm->category->name }}</span></td>
                            <td class="p-4 font-mono text-xs">{{ $umkm->whatsapp_number }}</td>
                            <td class="p-4">
                                @if($umkm->is_verified)
                                    <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-500/20 text-emerald-300">Verified</span>
                                @else
                                    <span class="text-slate-500 text-xs">Regular</span>
                                @endif
                            </td>
                            <td class="p-4 text-right space-x-2">
                                <form action="{{ route('admin.umkms.destroy', $umkm->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus UMKM ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-rose-400 hover:text-rose-300 font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-800">
            {{ $umkms->links() }}
        </div>
    </div>

    <!-- Create Modal -->
    <div x-show="openCreateModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" x-cloak>
        <div class="bg-slate-900 border border-slate-800 rounded-2xl max-w-2xl w-full p-6 space-y-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                <h3 class="text-lg font-bold text-white">Tambah Profil UMKM Baru</h3>
                <button @click="openCreateModal = false" class="text-slate-400 hover:text-white">&times;</button>
            </div>

            <form action="{{ route('admin.umkms.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Nama Bisnis</label>
                        <input type="text" name="business_name" required class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white text-sm focus:border-emerald-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Nama Pemilik</label>
                        <input type="text" name="owner_name" required class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white text-sm focus:border-emerald-500 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Kategori UMKM</label>
                        <select name="category_id" required class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-slate-300 text-sm focus:border-emerald-500">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Nomor WhatsApp (Contoh: 628123456789)</label>
                        <input type="text" name="whatsapp_number" required class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white text-sm focus:border-emerald-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">Alamat Lengkap</label>
                    <input type="text" name="address" required class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white text-sm focus:border-emerald-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">Deskripsi Produk & Usaha</label>
                    <textarea name="description" rows="4" required class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white text-sm focus:border-emerald-500 focus:outline-none"></textarea>
                </div>

                <div class="flex items-center space-x-2">
                    <input type="checkbox" name="is_verified" value="1" id="is_verified_umkm" class="rounded bg-slate-950 border-slate-800 text-emerald-500 focus:ring-emerald-500">
                    <label for="is_verified_umkm" class="text-xs text-slate-300 font-semibold">Tandai Sebagai UMKM Terverifikasi (Badge Verified)</label>
                </div>

                <div class="pt-4 border-t border-slate-800 flex justify-end space-x-3">
                    <button type="button" @click="openCreateModal = false" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-bold text-slate-950 bg-emerald-400 hover:bg-emerald-300">Simpan Profil</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
