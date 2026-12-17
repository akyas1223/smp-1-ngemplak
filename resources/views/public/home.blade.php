@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="hero">
    <img src="{{ asset('images/sekolah-ngemplak.webp') }}" alt="Gedung SMP Negeri 1 Ngemplak" fetchpriority="high" class="hero-image">
    <div class="hero-overlay" aria-hidden="true"></div>
    <div class="wrap relative z-10 flex min-h-[29rem] items-center py-16 sm:min-h-[34rem] lg:min-h-[calc(100svh-5rem)]">
        <div class="max-w-2xl">
            <p class="eyebrow text-white/70">Kabupaten Boyolali, Jawa Tengah</p>
            <h1 class="mt-4 text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl">SMP Negeri 1 Ngemplak</h1>
            <p class="mt-5 max-w-xl text-base leading-8 text-white/85">Informasi resmi profil, kegiatan, berita, dan layanan sekolah dalam satu portal.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('profile') }}" class="btn btn-white">Profil Sekolah</a>
                <a href="{{ route('posts') }}" class="btn btn-ghost">Berita &amp; Pengumuman</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap grid items-start gap-10 md:grid-cols-12 md:gap-14">
        <div class="md:col-span-4">
            <div class="aspect-[4/5] overflow-hidden rounded-xl bg-slate-100">
                @if($profile->principal_photo)
                    <img src="{{ asset('storage/' . $profile->principal_photo) }}" alt="{{ $profile->principal_name }}" class="h-full w-full object-cover">
                @endif
            </div>
            <p class="mt-4 font-semibold text-slate-900">{{ $profile->principal_name }}</p>
            <p class="text-sm text-slate-500">Kepala Sekolah</p>
        </div>
        <div class="md:col-span-8">
            <p class="eyebrow">Sambutan Kepala Sekolah</p>
            <h2 class="section-title mt-3">Membangun lingkungan belajar yang baik</h2>
            <p class="mt-5 line-clamp-6 whitespace-pre-line text-base leading-8 text-slate-600">{{ $profile->welcome_speech ?: 'Selamat datang di website resmi SMP Negeri 1 Ngemplak.' }}</p>
            <a href="{{ route('profile') }}#sambutan" class="text-link mt-5 inline-flex">Baca sambutan lengkap <span aria-hidden="true">&rarr;</span></a>
        </div>
    </div>
</section>

<section class="section border-y border-slate-200 bg-white">
    <div class="wrap">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Informasi Terbaru</p>
                <h2 class="section-title mt-2">Berita &amp; Pengumuman</h2>
            </div>
            <a href="{{ route('posts') }}" class="text-link">Lihat semua <span aria-hidden="true">&rarr;</span></a>
        </div>
        <div class="grid gap-6 md:grid-cols-3">
            @forelse($latestPosts as $post)
                <article class="card overflow-hidden">
                    <a href="{{ route('posts.detail', $post->slug) }}" class="block aspect-[16/10] overflow-hidden bg-slate-100">
                        @if($post->thumbnail)
                            <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="h-full w-full object-cover">
                        @endif
                    </a>
                    <div class="p-5">
                        <p class="text-xs text-slate-500">{{ $post->category }} · {{ ($post->published_at ?? $post->created_at)->format('d M Y') }}</p>
                        <h3 class="mt-2 font-semibold leading-snug text-slate-900">
                            <a href="{{ route('posts.detail', $post->slug) }}" class="hover:text-blue-700">{{ $post->title }}</a>
                        </h3>
                        @if($post->excerpt)
                            <p class="mt-2 line-clamp-3 text-sm leading-7 text-slate-500">{{ $post->excerpt }}</p>
                        @endif
                    </div>
                </article>
            @empty
                <p class="text-sm text-slate-500 md:col-span-3">Belum ada berita atau pengumuman.</p>
            @endforelse
        </div>
    </div>
</section>

@if($featuredGalleries->isNotEmpty())
<section class="section">
    <div class="wrap">
        <div class="section-heading">
            <h2 class="section-title">Galeri Kegiatan</h2>
            <a href="{{ route('galleries') }}" class="text-link">Lihat galeri <span aria-hidden="true">&rarr;</span></a>
        </div>
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach($featuredGalleries as $gallery)
                <a href="{{ route('galleries') }}" class="group">
                    <div class="aspect-[4/3] overflow-hidden rounded-lg bg-slate-100">
                        <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.02]">
                    </div>
                    <p class="mt-3 line-clamp-1 text-sm font-medium text-slate-800">{{ $gallery->title }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($featuredTeachers->isNotEmpty())
<section class="section border-t border-slate-200 bg-white">
    <div class="wrap">
        <div class="section-heading">
            <h2 class="section-title">Guru &amp; Staf</h2>
            <a href="{{ route('teachers') }}" class="text-link">Lihat semua <span aria-hidden="true">&rarr;</span></a>
        </div>
        <div class="grid grid-cols-2 gap-5 lg:grid-cols-4">
            @foreach($featuredTeachers as $teacher)
                <article class="card p-4">
                    <div class="aspect-square overflow-hidden rounded-lg bg-slate-100">
                        @if($teacher->photo)
                            <img src="{{ asset('storage/' . $teacher->photo) }}" alt="{{ $teacher->name }}" class="h-full w-full object-cover">
                        @endif
                    </div>
                    <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-blue-700">{{ $teacher->type }}</p>
                    <h3 class="mt-1 font-semibold leading-snug text-slate-900">{{ $teacher->name }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ $teacher->position }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
