@extends('layouts.app')

@section('title', 'Galeri Foto Sekolah')

@section('content')
<div class="wrap py-14 sm:py-16">
    <div class="grid grid-cols-2 gap-5 md:grid-cols-3">
        @forelse($galleries as $gallery)
            <figure>
                <button type="button" class="thumb group block aspect-[4/3] w-full cursor-zoom-in"
                    data-preview data-src="{{ asset('storage/' . $gallery->image) }}" data-title="{{ $gallery->title }}" data-desc="{{ $gallery->description }}"
                    aria-label="Perbesar foto {{ $gallery->title }}">
                    <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}">
                </button>
                <figcaption class="mt-3">
                    <h3 class="text-sm font-semibold text-ink">{{ $gallery->title }}</h3>
                    @if($gallery->description)
                        <p class="mt-1 line-clamp-2 text-xs leading-6 text-muted">{{ $gallery->description }}</p>
                    @endif
                    <p class="mt-1 text-xs text-muted/80">{{ $gallery->activity_date ? $gallery->activity_date->format('d M Y') : 'Dokumentasi Sekolah' }}</p>
                </figcaption>
            </figure>
        @empty
            <p class="py-16 text-center text-sm text-muted col-span-full">Belum ada foto dokumentasi yang tersedia.</p>
        @endforelse
    </div>

    <div class="mt-14">{{ $galleries->links() }}</div>
</div>

{{-- Lightbox --}}
<div id="imageModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 p-4 [&:not(.hidden)]:flex" role="dialog" aria-modal="true">
    <div class="w-full max-w-3xl overflow-hidden rounded-lg bg-white">
        <div class="relative flex max-h-[70vh] items-center justify-center bg-black">
            <img id="modalImg" src="" alt="" class="max-h-[70vh] w-auto object-contain">
            <button type="button" data-close aria-label="Tutup" class="absolute right-3 top-3 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-black/60 text-white hover:bg-black">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <div class="p-5">
            <h3 id="modalTitle" class="font-serif text-lg font-semibold text-ink"></h3>
            <p id="modalDesc" class="mt-1 text-sm leading-7 text-muted"></p>
        </div>
    </div>
</div>
@endsection