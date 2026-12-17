<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Website Resmi') - SMP Negeri 1 Ngemplak</title>
    <meta name="description" content="@yield('meta_description', 'Website resmi SMP Negeri 1 Ngemplak, Kabupaten Boyolali, Jawa Tengah.')">
    <link rel="icon" type="image/png" href="{{ asset('images/smpn1-ngemplak.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="site-shell flex min-h-screen flex-col font-sans antialiased">
@php
    $teacherTypes = ['Semua', 'Pimpinan', 'Guru', 'Tenaga Kependidikan'];
    $kategori = request('kategori');
    $nav = [
        ['Beranda', route('home'), request()->routeIs('home')],
        ['Profil Sekolah', route('profile'), request()->routeIs('profile')],
        ['Guru & Staf', null, request()->routeIs('teachers'), collect($teacherTypes)->map(fn ($type) => [
            $type,
            $type === 'Semua' ? route('teachers') : route('teachers', ['type' => $type]),
            request()->routeIs('teachers') && request('type', 'Semua') === $type,
        ])->all()],
        ['Berita & Pengumuman', null, request()->routeIs('posts*'), [
            ['Semua Kategori', route('posts'), request()->routeIs('posts') && !$kategori],
            ['Berita', route('posts', ['kategori' => 'Berita']), $kategori === 'Berita'],
            ['Pengumuman', route('posts', ['kategori' => 'Pengumuman']), $kategori === 'Pengumuman'],
        ]],
        ['Kegiatan Sekolah', null, request()->routeIs('achievements', 'extracurriculars', 'galleries'), [
            ['Prestasi', route('achievements'), request()->routeIs('achievements')],
            ['Ekstrakurikuler', route('extracurriculars'), request()->routeIs('extracurriculars')],
            ['Galeri Foto', route('galleries'), request()->routeIs('galleries')],
        ]],
        ['Kontak', route('contact'), request()->routeIs('contact')],
    ];
@endphp

<header class="site-header sticky top-0 z-40">
    <div class="wrap flex h-20 items-center justify-between gap-5">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
            <img src="{{ asset('images/smpn1-ngemplak.png') }}" alt="Lambang SMP Negeri 1 Ngemplak" class="h-12 w-12 object-contain">
            <span class="min-w-0 leading-tight">
                <span class="block truncate text-sm font-bold text-slate-900 sm:text-base">SMP Negeri 1 Ngemplak</span>
                <span class="block truncate text-[10px] text-slate-500 sm:text-xs">Kabupaten Boyolali, Jawa Tengah</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
            @foreach($nav as $item)
                @if(isset($item[3]))
                    <div class="relative" data-drop>
                        <button type="button" class="nav-link" aria-haspopup="true" aria-expanded="false" @if($item[2]) aria-current="page" @endif>
                            {{ $item[0] }}
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="menu-panel">
                            @foreach($item[3] as $sub)
                                <a href="{{ $sub[1] }}" @if($sub[2]) aria-current="true" @endif>{{ $sub[0] }}</a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ $item[1] }}" class="nav-link" @if($item[2]) aria-current="page" @endif>{{ $item[0] }}</a>
                @endif
            @endforeach
        </nav>

        <button type="button" id="menuBtn" aria-label="Buka navigasi" aria-expanded="false" class="icon-button lg:hidden">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
    </div>

    <nav id="mobileMenu" class="hidden border-t border-slate-200 bg-white lg:hidden" aria-label="Navigasi seluler">
        <div class="wrap divide-y divide-slate-100 py-2">
            @foreach($nav as $item)
                @if(isset($item[3]))
                    <div data-acc>
                        <button type="button" aria-expanded="false" class="mobile-nav-button">
                            {{ $item[0] }}
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div data-acc-body class="hidden pb-3 pl-3">
                            @foreach($item[3] as $sub)
                                <a href="{{ $sub[1] }}" class="mobile-subnav {{ $sub[2] ? 'is-active' : '' }}">{{ $sub[0] }}</a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ $item[1] }}" class="mobile-nav-link {{ $item[2] ? 'is-active' : '' }}">{{ $item[0] }}</a>
                @endif
            @endforeach
        </div>
    </nav>
</header>

<main class="flex-grow">
    @yield('content')
</main>

<footer class="bg-blue-700 text-blue-50">
    <div class="wrap py-10 sm:py-12">
        <div class="grid gap-8 md:grid-cols-12">
            <div class="md:col-span-5">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/smpn1-ngemplak.png') }}" alt="" class="h-11 w-11 object-contain">
                    <div>
                        <p class="font-semibold text-white">SMP Negeri 1 Ngemplak</p>
                        <p class="text-xs text-blue-100">Kabupaten Boyolali, Jawa Tengah</p>
                    </div>
                </div>
                <p class="mt-4 max-w-sm text-sm leading-7 text-blue-100">Website resmi untuk informasi sekolah, berita, kegiatan, dan layanan komunikasi.</p>
            </div>
            <div class="md:col-span-3">
                <p class="footer-heading">Tautan</p>
                <div class="space-y-2 text-sm">
                    <a href="{{ route('profile') }}" class="footer-link">Profil Sekolah</a>
                    <a href="{{ route('teachers') }}" class="footer-link">Guru &amp; Staf</a>
                    <a href="{{ route('posts') }}" class="footer-link">Berita &amp; Pengumuman</a>
                    <a href="{{ route('galleries') }}" class="footer-link">Galeri</a>
                </div>
            </div>
            <div class="md:col-span-4">
                <p class="footer-heading">Kontak</p>
                <div class="space-y-2 text-sm leading-6 text-blue-100">
                    <p>{{ $profile->address ?? 'Kecamatan Ngemplak, Kabupaten Boyolali, Jawa Tengah' }}</p>
                    @if(!empty($profile?->phone))
                        <a href="tel:{{ $profile->phone }}" class="footer-link">{{ $profile->phone }}</a>
                    @endif
                    @if(!empty($profile?->email))
                        <a href="mailto:{{ $profile->email }}" class="footer-link break-all">{{ $profile->email }}</a>
                    @endif
                </div>
            </div>
        </div>
        <div class="mt-9 border-t border-white/20 pt-5 text-xs text-blue-100">&copy; {{ date('Y') }} SMP Negeri 1 Ngemplak.</div>
    </div>
</footer>
</body>
</html>
