@extends('layouts.admin')

@section('title', 'Unggah Foto Galeri')
@section('header_title', 'Unggah Dokumentasi Foto Kegiatan')

@section('content')
<div class="max-w-2xl space-y-6">

    <!-- Top Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.galleries.index') }}" class="text-xs font-semibold text-slate-600 hover:text-blue-600 transition">
            Kembali ke Daftar Galeri
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white border border-slate-200 rounded-lg p-6 sm:p-8 shadow-xs">
        <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Dokumentasi Kegiatan <span class="text-rose-600">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required autofocus
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-700 focus:outline-none"
                    placeholder="Upacara Peringatan Hari Pendidikan Nasional">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Kegiatan</label>
                <input type="date" name="activity_date" value="{{ old('activity_date', date('Y-m-d')) }}"
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md font-mono focus:ring-2 focus:ring-blue-700 focus:outline-none">
            </div>

            <!-- Upload File Gambar -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">File Foto Kegiatan <span class="text-rose-600">*</span></label>
                <div class="mb-2 h-36 w-48 overflow-hidden rounded-md border border-slate-300 bg-slate-100">
                    <img id="gallery-image-preview" hidden alt="Pratinjau foto kegiatan" class="h-full w-full object-cover">
                </div>
                <input type="file" name="image" accept="image/*" data-image-preview="gallery-image-preview" required
                    class="text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <span class="block text-[11px] text-slate-400 mt-1">Format: JPG, JPEG, PNG, WEBP, SVG (Maks. 3 MB)</span>
            </div>

            <!-- Deskripsi Singkat -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi / Keterangan Dokumentasi</label>
                <textarea name="description" rows="3"
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-700 focus:outline-none leading-relaxed"
                    placeholder="Uraikan lokasi, suasana, dan pihak yang terlibat dalam kegiatan.">{{ old('description') }}</textarea>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.galleries.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800 transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold rounded-md shadow-xs transition cursor-pointer">
                    Simpan Foto ke Galeri
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
