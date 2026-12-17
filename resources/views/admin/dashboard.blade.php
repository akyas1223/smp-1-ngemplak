@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header_title', 'Ringkasan Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Welcome Card -->
    <div class="bg-blue-600 text-white rounded-lg p-6 sm:p-8 shadow-xs border border-blue-700 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-2">
            <span class="inline-block px-2.5 py-0.5 rounded bg-blue-700 border border-blue-500 text-[11px] font-semibold text-blue-100 uppercase tracking-wider">
                Panel Administrator
            </span>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-white">
                Selamat Datang, {{ auth()->user()->name }}
            </h1>
            <p class="text-xs sm:text-sm text-blue-100 max-w-xl">
                Kelola profil sekolah, publikasi berita dan pengumuman, direktori guru dan staf, serta galeri kegiatan SMP Negeri 1 Ngemplak.
            </p>
        </div>

        <!-- Quick Shortcut Actions -->
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('admin.posts.create') }}" class="px-3.5 py-2 rounded-md bg-white text-blue-700 hover:bg-slate-100 text-xs font-bold transition shadow-xs">
                Tulis Berita
            </a>
            <a href="{{ route('admin.teachers.create') }}" class="px-3.5 py-2 rounded-md bg-blue-700 hover:bg-blue-800 text-white border border-blue-500 text-xs font-semibold transition">
                Tambah Guru
            </a>
            <a href="{{ route('admin.galleries.create') }}" class="px-3.5 py-2 rounded-md bg-blue-700 hover:bg-blue-800 text-white border border-blue-500 text-xs font-semibold transition">
                Unggah Galeri
            </a>
        </div>
    </div>

    <!-- Statistics Overview Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200 rounded-lg p-5 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Total Publikasi</span>
            <span class="text-2xl font-extrabold text-slate-900 mt-1 block">{{ $stats['total_posts'] }}</span>
            <span class="text-[11px] text-slate-500 mt-0.5 block">
                {{ $stats['total_news'] }} Berita / {{ $stats['total_announcements'] }} Pengumuman
            </span>
        </div>

        <div class="bg-white border border-slate-200 rounded-lg p-5 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Guru &amp; Tenaga Staf</span>
            <span class="text-2xl font-extrabold text-slate-900 mt-1 block">{{ $stats['total_teachers'] }}</span>
            <span class="text-[11px] text-emerald-700 font-semibold mt-0.5 block">
                Status Aktif
            </span>
        </div>

        <div class="bg-white border border-slate-200 rounded-lg p-5 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Foto Galeri</span>
            <span class="text-2xl font-extrabold text-slate-900 mt-1 block">{{ $stats['total_galleries'] }}</span>
            <span class="text-[11px] text-slate-500 mt-0.5 block">
                Dokumentasi Sekolah
            </span>
        </div>

    </div>

    <!-- Main Grid: Recent Posts & Quick Previews -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Recent Posts Table (Col 8) -->
        <div class="lg:col-span-8 bg-white border border-slate-200 rounded-lg shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Publikasi Artikel Terbaru</h2>
                    <p class="text-xs text-slate-500">Daftar warta yang baru diterbitkan atau diperbarui.</p>
                </div>
                <a href="{{ route('admin.posts.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800">
                    Kelola Semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 uppercase font-semibold">
                        <tr>
                            <th class="px-4 py-3">Artikel</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentPosts as $post)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-4 py-3">
                                    <div class="font-bold text-slate-800 line-clamp-1 max-w-xs">{{ $post->title }}</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">Oleh: {{ $post->author->name ?? 'Admin' }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $post->category === 'Pengumuman' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ $post->category }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if($post->is_published)
                                        <span class="text-[11px] text-emerald-700 font-semibold">Terbit</span>
                                    @else
                                        <span class="text-[11px] text-slate-500 font-medium">Draf</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-500 font-mono">
                                    {{ $post->published_at ? $post->published_at->format('d/m/Y') : '-' }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.posts.edit', $post->id) }}" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold transition">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-400">Belum ada artikel.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- School Info & Quick Cards (Col 4) -->
        <div class="lg:col-span-4 space-y-6">

            <!-- Profile Overview Card -->
            <div class="bg-white border border-slate-200 rounded-lg p-5 shadow-xs space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">Status Profil Sekolah</h3>
                    <a href="{{ route('admin.profile.index') }}" class="text-xs text-blue-600 font-semibold hover:underline">Ubah Profil</a>
                </div>

                <div class="space-y-2 text-xs">
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">Nama Satuan</span>
                        <span class="font-bold text-slate-800">{{ $profile->school_name ?? 'SMP Negeri 1 Ngemplak' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">NPSN</span>
                        <span class="font-mono font-semibold text-slate-800">{{ $profile->npsn ?: '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">Akreditasi</span>
                        <span class="font-bold text-emerald-700">{{ $profile->accreditation ?: '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-slate-500">Kepala Sekolah</span>
                        <span class="font-medium text-slate-800">{{ $profile->principal_name ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Recent Teachers Mini Card -->
            <div class="bg-white border border-slate-200 rounded-lg p-5 shadow-xs space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">Guru Terbaru</h3>
                    <a href="{{ route('admin.teachers.index') }}" class="text-xs text-blue-600 font-semibold hover:underline">Kelola</a>
                </div>

                <div class="space-y-2.5">
                    @foreach($recentTeachers as $t)
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                                @if($t->photo)
                                    <img src="{{ asset('storage/' . $t->photo) }}" alt="{{ $t->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center font-bold text-xs text-blue-700">G</div>
                                @endif
                            </div>
                            <div class="truncate text-xs flex-1">
                                <span class="font-bold text-slate-800 block truncate">{{ $t->name }}</span>
                                <span class="text-slate-500 text-[11px] block truncate">{{ $t->position }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
