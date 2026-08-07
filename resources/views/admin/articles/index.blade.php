@extends('layouts.app')

@section('title', 'Kelola Berita - Admin Panel')

@section('content')
<div class="max-w-container-max mx-auto px-gutter py-stack-md space-y-stack-lg" x-data="{ openCreateModal: false }">
    @if(session('success'))
        <div class="p-4 rounded-xl bg-secondary-fixed text-on-secondary-fixed-variant text-xs font-bold flex items-center justify-between border border-secondary-fixed-dim shadow-sm">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-surface-variant pb-stack-sm">
        <div>
            <span class="text-xs font-bold text-primary uppercase tracking-widest">CMS Berita</span>
            <h1 class="font-headline-lg text-2xl sm:text-headline-lg font-bold text-on-surface">Kelola Artikel Berita</h1>
        </div>

        <button @click="openCreateModal = true" class="px-5 py-2.5 rounded-lg text-xs font-bold text-on-primary bg-primary hover:bg-primary-container shadow-sm transition-all flex items-center gap-1.5 self-start sm:self-auto">
            <span class="material-symbols-outlined text-[16px]">add</span> Tambah Berita Baru
        </button>
    </div>

    <!-- Table Container -->
    <div class="bg-surface-container-lowest rounded-xl border border-surface-variant/60 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-on-surface">
                <thead class="text-[11px] font-bold text-on-surface-variant uppercase bg-surface-container-low border-b border-surface-variant">
                    <tr>
                        <th class="p-4">Gambar</th>
                        <th class="p-4">Judul Artikel</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Unggulan</th>
                        <th class="p-4">Pembaca</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-variant/40">
                    @foreach($articles as $article)
                        <tr class="hover:bg-surface-container-low/50 transition-colors">
                            <td class="p-4">
                                <img src="{{ $article->image_path ? (str_starts_with($article->image_path, 'http') ? $article->image_path : asset('storage/' . $article->image_path)) : 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=150&q=80' }}" 
                                     alt="" class="w-12 h-12 rounded-lg object-cover bg-surface-container">
                            </td>
                            <td class="p-4 font-bold text-on-surface max-w-xs truncate">{{ $article->title }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded text-[10px] font-bold bg-surface-container text-on-surface-variant uppercase">
                                    {{ $article->category->name }}
                                </span>
                            </td>
                            <td class="p-4">
                                @if($article->is_featured)
                                    <span class="px-2.5 py-1 rounded text-[10px] font-bold bg-news-vibrant text-on-primary">Ya</span>
                                @else
                                    <span class="text-on-surface-variant text-[10px]">Tidak</span>
                                @endif
                            </td>
                            <td class="p-4 font-semibold text-xs text-on-surface-variant">{{ number_format($article->view_count) }}</td>
                            <td class="p-4 text-right space-x-2">
                                <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-error hover:underline font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-surface-variant/50">
            {{ $articles->links() }}
        </div>
    </div>

    <!-- Create Modal -->
    <div x-show="openCreateModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm" x-cloak>
        <div class="bg-surface-container-lowest border border-surface-variant rounded-xl max-w-2xl w-full p-6 space-y-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-surface-variant pb-4">
                <h3 class="font-headline-md text-base font-bold text-on-surface">Tambah Berita Baru</h3>
                <button @click="openCreateModal = false" class="text-on-surface-variant hover:text-on-surface text-xl font-bold">&times;</button>
            </div>

            <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-on-surface-variant mb-1">Judul Artikel</label>
                    <input type="text" name="title" required class="w-full px-4 py-2.5 rounded-lg bg-surface-container border border-surface-variant text-on-surface text-xs focus:outline-none focus:ring-1 focus:ring-primary">
                </div>

                <div>
                    <label class="block text-xs font-bold text-on-surface-variant mb-1">Kategori</label>
                    <select name="category_id" required class="w-full px-4 py-2.5 rounded-lg bg-surface-container border border-surface-variant text-on-surface text-xs focus:outline-none">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-on-surface-variant mb-1">Konten Berita</label>
                    <textarea name="content" rows="5" required class="w-full px-4 py-2.5 rounded-lg bg-surface-container border border-surface-variant text-on-surface text-xs focus:outline-none focus:ring-1 focus:ring-primary"></textarea>
                </div>

                <div class="flex items-center space-x-2">
                    <input type="checkbox" name="is_featured" value="1" id="is_featured" class="rounded text-primary focus:ring-primary">
                    <label for="is_featured" class="text-xs text-on-surface font-semibold">Tandai Sebagai Berita Unggulan (Carousel)</label>
                </div>

                <div class="pt-4 border-t border-surface-variant flex justify-end space-x-3">
                    <button type="button" @click="openCreateModal = false" class="px-4 py-2 rounded-lg text-xs font-bold text-on-surface-variant hover:bg-surface-container">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-lg text-xs font-bold text-on-primary bg-primary hover:bg-primary-container">Terbitkan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
