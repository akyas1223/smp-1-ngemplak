@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="wrap py-14 sm:py-16">
    <div class="grid gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($activities as $activity)
            <article>
                @if($activity->image)
                    <div class="thumb aspect-[4/3]">
                        <img src="{{ asset('storage/' . $activity->image) }}" alt="{{ $activity->title }}">
                    </div>
                @endif
                @if($activity->activity_date)
                    <time datetime="{{ $activity->activity_date->toDateString() }}" class="mt-4 block text-xs text-muted">{{ $activity->activity_date->format('d M Y') }}</time>
                @endif
                <h2 class="mt-1.5 font-serif text-xl font-semibold leading-snug text-ink">{{ $activity->title }}</h2>
                @if($activity->description)
                    <p class="mt-2 whitespace-pre-line text-sm leading-7 text-muted">{{ $activity->description }}</p>
                @endif
            </article>
        @empty
            <div class="py-16 text-center sm:col-span-2 lg:col-span-3">
                <h2 class="font-serif text-lg font-semibold text-ink">Belum ada {{ strtolower($title) }} yang ditampilkan</h2>
                <p class="mt-1 text-sm text-muted">Informasi akan ditambahkan oleh pengelola sekolah.</p>
            </div>
        @endforelse
    </div>

    @if($activities->hasPages())
        <div class="mt-14">{{ $activities->links() }}</div>
    @endif
</div>
@endsection