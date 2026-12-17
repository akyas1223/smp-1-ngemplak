@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', Str::limit(strip_tags($post->excerpt ?? $post->content), 160))

@section('content')
<div class="wrap py-10 sm:py-14">
    <nav class="mb-8 flex items-center gap-2 overflow-x-auto whitespace-nowrap text-xs text-muted" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-brand">Beranda</a><span>/</span>
        <a href="{{ route('posts') }}" class="hover:text-brand">Berita &amp; Pengumuman</a><span>/</span>
        <a href="{{ route('posts', ['kategori' => $post->category]) }}" class="hover:text-brand">{{ $post->category }}</a>
    </nav>

    <div class="grid gap-12 lg:grid-cols-12">
        <article class="lg:col-span-8">
            <header>
                <p class="text-xs text-muted">
                    <span class="{{ $post->category === 'Pengumuman' ? 'tag-alt' : 'tag' }}">{{ $post->category }}</span>
                    <span class="mx-1.5">·</span>{{ ($post->published_at ?? $post->created_at)->format('d F Y, H:i') }} WIB
                </p>
                <h1 class="h-serif mt-3 text-3xl leading-tight sm:text-4xl">{{ $post->title }}</h1>
                <p class="mt-4 text-sm text-muted">Oleh {{ $post->author->name ?? 'Humas SMPN 1 Ngemplak' }}</p>
            </header>

            @if($post->thumbnail)
                <figure class="mt-8">
                    <div class="thumb">
                        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="max-h-[460px] w-full">
                    </div>
                    <figcaption class="mt-2 text-xs text-muted">Dokumentasi SMP Negeri 1 Ngemplak</figcaption>
                </figure>
            @endif

            @if($post->excerpt)
                <p class="mt-8 border-l-2 border-gold pl-5 font-serif text-lg italic leading-8 text-muted">{{ $post->excerpt }}</p>
            @endif

            <div class="prose-post mt-8 border-b border-line pb-10">{!! $post->content !!}</div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 text-sm">
                <a href="{{ route('posts') }}" class="link-more">&larr; Kembali ke daftar berita</a>
                <div class="flex items-center gap-4 text-muted">
                    <span>Bagikan:</span>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($post->title . ' - ' . url()->current()) }}" target="_blank" rel="noopener" class="font-semibold text-brand hover:underline">WhatsApp</a>
                    <button type="button" data-copy class="cursor-pointer font-semibold text-brand hover:underline">Salin tautan</button>
                </div>
            </div>
        </article>

        <aside class="space-y-10 lg:col-span-4">
            <div>
                <h3 class="eyebrow border-b border-line pb-3">Berita lainnya</h3>
                <div class="mt-5 space-y-5">
                    @forelse($relatedPosts as $rel)
                        <a href="{{ route('posts.detail', $rel->slug) }}" class="group flex gap-4">
                            <div class="thumb h-16 w-20 shrink-0">
                                @if($rel->thumbnail)
                                    <img src="{{ asset('storage/' . $rel->thumbnail) }}" alt="{{ $rel->title }}">
                                @endif
                            </div>
                            <div>
                                <h4 class="line-clamp-2 font-serif text-base font-semibold leading-snug text-ink group-hover:text-brand">{{ $rel->title }}</h4>
                                <p class="mt-1 text-xs text-muted">{{ ($rel->published_at ?? $rel->created_at)->format('d M Y') }}</p>
                            </div>
                        </a>
                    @empty
                        <p class="text-sm text-muted">Tidak ada artikel lain saat ini.</p>
                    @endforelse
                </div>
            </div>

            <div>
                <h3 class="eyebrow border-b border-line pb-3">Kategori</h3>
                <ul class="mt-4 space-y-2 text-sm">
                    <li><a href="{{ route('posts', ['kategori' => 'Berita']) }}" class="text-muted hover:text-brand">Berita &amp; Liputan Kegiatan</a></li>
                    <li><a href="{{ route('posts', ['kategori' => 'Pengumuman']) }}" class="text-muted hover:text-brand">Pengumuman &amp; Surat Edaran</a></li>
                </ul>
            </div>
        </aside>
    </div>
</div>

<script>
    document.querySelector('[data-copy]')?.addEventListener('click', (e) => {
        navigator.clipboard.writeText(location.href);
        e.target.textContent = 'Tersalin';
    });
</script>
@endsection