@extends('layouts.app')

@section('title', 'Berita & Pengumuman')

@section('content')
<div class="wrap py-14 sm:py-16">
    <div class="grid gap-x-8 gap-y-12 md:grid-cols-2 lg:grid-cols-3">
        @forelse($posts as $post)
            <article class="group">
                <a href="{{ route('posts.detail', $post->slug) }}" class="thumb block aspect-[16/10]">
                    @if($post->thumbnail)
                        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}">
                    @endif
                </a>
                <p class="mt-4 text-xs text-muted">
                    <span class="{{ $post->category === 'Pengumuman' ? 'tag-alt' : 'tag' }}">{{ $post->category }}</span>
                    <span class="mx-1.5">·</span>{{ ($post->published_at ?? $post->created_at)->format('d M Y') }}
                </p>
                <h2 class="mt-2 font-serif text-xl font-semibold leading-snug text-ink group-hover:text-brand">
                    <a href="{{ route('posts.detail', $post->slug) }}" class="line-clamp-2">{{ $post->title }}</a>
                </h2>
                <p class="mt-2 line-clamp-3 text-sm leading-7 text-muted">{{ $post->excerpt }}</p>
            </article>
        @empty
            <p class="py-16 text-center text-sm text-muted md:col-span-2 lg:col-span-3">Belum ada berita atau pengumuman yang sesuai.</p>
        @endforelse
    </div>

    <div class="mt-14">{{ $posts->links() }}</div>
</div>
@endsection