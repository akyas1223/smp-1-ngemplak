@extends('layouts.admin')

@section('title', 'Kelola Galeri Kegiatan')
@section('header_title', 'Kelola Galeri Dokumentasi Kegiatan')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white border border-slate-200 rounded-lg p-5 shadow-xs">
        <div>
            <h1 class="text-base font-bold text-slate-900">Galeri Foto Dokumentasi Sekolah</h1>
            <p class="text-xs text-slate-500 mt-0.5">Semua foto dokumentasi sekolah ditampilkan dalam satu galeri.</p>
        </div>
        <a href="{{ route('admin.galleries.create') }}" class="px-4 py-2 text-xs font-bold text-white bg-blue-600 hover:bg-blue-500 rounded-md transition shadow-xs self-start sm:self-auto">
            Unggah Foto Baru
        </a>
    </div>

    <!-- Search Toolbar -->
    <div class="bg-white border border-slate-200 rounded-lg p-4 shadow-xs">
        <form action="{{ route('admin.galleries.index') }}" method="GET" class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="w-full sm:ml-auto sm:w-72">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Masukkan kata kunci judul kegiatan"
                    class="w-full px-3 py-1.5 text-xs border border-slate-300 rounded-md bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </form>
    </div>

    <!-- Galleries Grid / Table -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($galleries as $gallery)
            <div class="bg-white border border-slate-200 rounded-lg overflow-hidden flex flex-col justify-between hover:border-slate-300 transition shadow-xs group">
                <div class="relative aspect-4/3 bg-slate-100 overflow-hidden">
                    <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover group-hover:scale-102 transition duration-300">
                </div>

                <div class="p-4 flex-1 flex flex-col justify-between space-y-2">
                    <div>
                        <h3 class="text-xs font-bold text-slate-900 line-clamp-2 leading-snug">
                            {{ $gallery->title }}
                        </h3>
                        @if($gallery->description)
                            <p class="text-[11px] text-slate-500 line-clamp-2 mt-1">
                                {{ $gallery->description }}
                            </p>
                        @endif
                    </div>

                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-400 font-mono">{{ $gallery->activity_date ? $gallery->activity_date->format('d/m/Y') : '-' }}</span>
                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('admin.galleries.edit', $gallery->id) }}" class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 hover:bg-blue-100 font-semibold transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto galeri ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 hover:bg-rose-100 font-semibold transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center bg-white border border-slate-200 rounded-lg text-slate-400 text-sm">
                Belum ada foto galeri yang tersimpan.
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $galleries->links() }}
    </div>

</div>
@endsection
