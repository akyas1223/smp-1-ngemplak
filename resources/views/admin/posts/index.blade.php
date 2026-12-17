@extends('layouts.admin')

@section('title', 'Kelola Berita & Pengumuman')
@section('header_title', 'Kelola Berita & Pengumuman')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white border border-slate-200 rounded-lg p-5 shadow-xs">
        <div>
            <h1 class="text-base font-bold text-slate-900">Daftar Publikasi Artikel</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola seluruh warta berita prestasi dan surat pengumuman resmi sekolah.</p>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="px-4 py-2 text-xs font-bold text-white bg-blue-600 hover:bg-blue-500 rounded-md transition shadow-xs self-start sm:self-auto">
            Tulis Artikel Baru
        </a>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white border border-slate-200 rounded-lg p-4 shadow-xs">
        <form action="{{ route('admin.posts.index') }}" method="GET" class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <select name="category" onchange="this.form.submit()" class="px-3 py-1.5 text-xs border border-slate-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-blue-700">
                    <option value="Semua">Semua Kategori</option>
                    <option value="Berita" {{ request('category') === 'Berita' ? 'selected' : '' }}>Berita</option>
                    <option value="Pengumuman" {{ request('category') === 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                </select>

                <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 text-xs border border-slate-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-blue-700">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Terpublikasi</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draf</option>
                </select>
            </div>

            <div class="w-full sm:w-72">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Masukkan kata kunci judul artikel"
                    class="w-full px-3 py-1.5 text-xs border border-slate-300 rounded-md bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </form>
    </div>

    <!-- Posts Table -->
    <div class="bg-white border border-slate-200 rounded-lg shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead class="bg-slate-50 text-slate-700 uppercase font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3.5 w-16">Foto</th>
                        <th class="px-4 py-3.5">Judul Artikel</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Penulis</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5">Tanggal</th>
                        <th class="px-4 py-3.5 text-right w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($posts as $post)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3">
                                <div class="w-12 h-9 rounded bg-slate-100 overflow-hidden border border-slate-200 shrink-0">
                                    @if($post->thumbnail)
                                        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="font-bold text-slate-900 hover:text-blue-700 transition line-clamp-1">
                                    {{ $post->title }}
                                </a>
                                <span class="text-[11px] text-slate-400 block line-clamp-1 mt-0.5">{{ $post->excerpt }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $post->category === 'Pengumuman' ? 'bg-amber-100 text-amber-900 border border-amber-200' : 'bg-blue-100 text-blue-900 border border-blue-200' }}">
                                    {{ $post->category }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                {{ $post->author->name ?? 'Admin' }}
                            </td>
                            <td class="px-4 py-3">
                                @if($post->is_published)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Terbit
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-500">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        Draf
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-mono text-slate-500 whitespace-nowrap">
                                {{ $post->published_at ? $post->published_at->format('d/m/Y') : $post->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('posts.detail', $post->slug) }}" target="_blank" title="Lihat di web" class="px-2 py-1 rounded bg-slate-100 text-slate-600 hover:bg-slate-200 transition font-semibold">
                                    Lihat
                                </a>
                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="px-2 py-1 rounded bg-blue-50 text-blue-700 hover:bg-blue-100 transition font-semibold">
                                    Edit
                                </a>
                                <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1 rounded bg-rose-50 text-rose-700 hover:bg-rose-100 transition font-semibold">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-slate-400">
                                Tidak ada data artikel yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $posts->links() }}
        </div>
    </div>

</div>
@endsection
