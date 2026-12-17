@extends('layouts.admin')

@section('title', 'Kelola Kegiatan Sekolah')
@section('header_title', 'Kelola Prestasi & Ekstrakurikuler')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 rounded-lg border border-slate-200 bg-white p-5 shadow-xs sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-base font-bold text-slate-900">Prestasi dan Ekstrakurikuler</h1>
            <p class="mt-0.5 text-xs text-slate-500">Kelola informasi yang ditampilkan pada halaman publik.</p>
        </div>
        <a href="{{ route('admin.activities.create') }}" class="self-start rounded-md bg-blue-600 px-4 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-blue-500 sm:self-auto">
            Tambah Kegiatan
        </a>
    </div>

    <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-xs">
        <form action="{{ route('admin.activities.index') }}" method="GET" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <select name="type" onchange="this.form.submit()" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-700 sm:w-auto">
                <option value="">Semua Kegiatan</option>
                <option value="Prestasi" {{ request('type') === 'Prestasi' ? 'selected' : '' }}>Prestasi</option>
                <option value="Ekstrakurikuler" {{ request('type') === 'Ekstrakurikuler' ? 'selected' : '' }}>Ekstrakurikuler</option>
            </select>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Masukkan judul atau deskripsi"
                class="w-full rounded-md border border-slate-300 bg-slate-50 px-3 py-2 text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 sm:w-72">
        </form>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($activities as $activity)
            <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-xs">
                @if($activity->image)
                    <div class="aspect-4/3 overflow-hidden bg-slate-100">
                        <img src="{{ asset('storage/' . $activity->image) }}" alt="{{ $activity->title }}" class="h-full w-full object-cover">
                    </div>
                @endif
                <div class="space-y-3 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="rounded bg-blue-50 px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-blue-800">{{ $activity->type }}</span>
                            <h2 class="mt-2 text-sm font-bold text-slate-900">{{ $activity->title }}</h2>
                        </div>
                        @if($activity->activity_date)
                            <time datetime="{{ $activity->activity_date->toDateString() }}" class="shrink-0 text-[10px] text-slate-500">
                                {{ $activity->activity_date->format('d/m/Y') }}
                            </time>
                        @endif
                    </div>
                    @if($activity->description)
                        <p class="line-clamp-3 whitespace-pre-line text-xs leading-5 text-slate-600">{{ $activity->description }}</p>
                    @endif
                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                        <a href="{{ route('admin.activities.edit', $activity) }}" class="rounded bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700 hover:bg-blue-100">Edit</a>
                        <form action="{{ route('admin.activities.destroy', $activity) }}" method="POST" onsubmit="return confirm('Hapus data kegiatan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-lg border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                <h2 class="text-sm font-semibold text-slate-700">Belum ada data kegiatan</h2>
                <p class="mt-1 text-xs text-slate-500">Tambahkan prestasi atau ekstrakurikuler untuk ditampilkan di website.</p>
            </div>
        @endforelse
    </div>

    @if($activities->hasPages())
        <div class="rounded-lg border border-slate-200 bg-white p-4">{{ $activities->links() }}</div>
    @endif
</div>
@endsection
