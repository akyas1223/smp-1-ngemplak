@extends('layouts.admin')

@section('title', 'Edit Artikel')
@section('header_title', 'Perbarui Artikel Berita / Pengumuman')

@section('content')
<div class="max-w-4xl space-y-6">

    <!-- Top Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.posts.index') }}" class="text-xs font-semibold text-slate-600 hover:text-blue-600 transition">
            Kembali ke Daftar Artikel
        </a>
        <a href="{{ route('posts.detail', $post->slug) }}" target="_blank" class="text-xs font-semibold text-blue-700 hover:underline">
            Lihat Halaman Publik &rarr;
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white border border-slate-200 rounded-lg p-6 sm:p-8 shadow-xs">
        <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Judul Artikel -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Artikel <span class="text-rose-600">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $post->title) }}" required
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-700 focus:outline-none">
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori <span class="text-rose-600">*</span></label>
                    <select name="category" required class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-700 focus:outline-none bg-white">
                        <option value="Berita" {{ old('category', $post->category) === 'Berita' ? 'selected' : '' }}>Berita</option>
                        <option value="Pengumuman" {{ old('category', $post->category) === 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                    </select>
                </div>
            </div>

            <!-- Thumbnail Upload & Current Preview -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pratinjau Gambar Sampul / Thumbnail</label>
                <div class="mb-2 h-28 w-48 overflow-hidden rounded-md border border-slate-300 bg-slate-100">
                    <img id="post-thumbnail-preview" @if($post->thumbnail) src="{{ asset('storage/' . $post->thumbnail) }}" @else hidden @endif alt="Pratinjau thumbnail" class="h-full w-full object-cover">
                </div>
                <input type="file" name="thumbnail" accept="image/*" data-image-preview="post-thumbnail-preview"
                    class="text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <span class="block text-[11px] text-slate-400 mt-1">Kosongkan jika tidak ingin mengganti gambar. Maks. 2 MB.</span>
            </div>

            <!-- Ringkasan / Excerpt -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Ringkasan Singkat (Lead / Excerpt)</label>
                <textarea name="excerpt" rows="2"
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-700 focus:outline-none leading-relaxed">{{ old('excerpt', $post->excerpt) }}</textarea>
            </div>

            <!-- Isi Konten Artikel -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Isi Lengkap Konten Artikel <span class="text-rose-600">*</span></label>
                <textarea name="content" rows="12" required
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-700 focus:outline-none leading-relaxed font-mono">{{ old('content', $post->content) }}</textarea>
            </div>

            <!-- Status Publikasi & Tanggal -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-100 items-center">
                <div class="flex items-center gap-2">
                    <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $post->is_published) ? 'checked' : '' }}
                        class="rounded border-slate-300 text-blue-700 focus:ring-blue-600">
                    <label for="is_published" class="text-xs font-semibold text-slate-700 cursor-pointer">
                        Publikasikan Langsung ke Halaman Publik
                    </label>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tanggal & Waktu Penerbitan</label>
                    <input type="datetime-local" name="published_at"
                        value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}"
                        class="w-full px-3 py-1.5 text-xs border border-slate-300 rounded-md font-mono focus:ring-2 focus:ring-blue-700 focus:outline-none">
                </div>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.posts.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800 transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold rounded-md shadow-xs transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
