@extends('layouts.admin')

@section('title', 'Pesan Pengunjung')
@section('header_title', 'Rekap Pesan Pengunjung')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 rounded-lg border border-slate-200 bg-white p-5 shadow-xs sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-base font-bold text-slate-900">Pesan dan Permohonan Informasi</h1>
            <p class="mt-0.5 text-xs text-slate-500">Daftar pesan yang dikirim melalui halaman kontak website publik.</p>
        </div>
        <div class="rounded-lg border border-blue-100 bg-blue-50 px-4 py-3 text-sm text-blue-900">
            <span class="text-xs font-semibold text-blue-700">Total pesan</span>
            <span class="ml-2 font-bold">{{ number_format($totalMessages) }}</span>
        </div>
    </div>

    <div class="space-y-4">
        @forelse($messages as $message)
            <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
                <div class="flex flex-col gap-3 border-b border-slate-100 pb-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">{{ $message->name }}</h2>
                        <p class="mt-1 break-all text-xs text-blue-700">{{ $message->contact }}</p>
                    </div>
                    <time datetime="{{ $message->created_at->toIso8601String() }}" class="shrink-0 text-[11px] text-slate-500">
                        {{ $message->created_at->format('d/m/Y H:i') }}
                    </time>
                </div>
                <p class="mt-4 whitespace-pre-line break-words text-sm leading-6 text-slate-700">{{ $message->message }}</p>
            </article>
        @empty
            <div class="rounded-lg border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                <h2 class="text-sm font-semibold text-slate-700">Belum ada pesan pengunjung</h2>
                <p class="mt-1 text-xs text-slate-500">Pesan yang dikirim melalui halaman kontak akan tercatat di sini.</p>
            </div>
        @endforelse
    </div>

    @if($messages->hasPages())
        <div class="rounded-lg border border-slate-200 bg-white p-4">
            {{ $messages->links() }}
        </div>
    @endif
</div>
@endsection
