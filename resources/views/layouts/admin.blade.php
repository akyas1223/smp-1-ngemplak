<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin') - SMP Negeri 1 Ngemplak</title>

    <link rel="icon" type="image/png" href="{{ asset('images/smpn1-ngemplak.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex flex-col antialiased text-slate-800 font-sans">
    <div class="flex h-screen overflow-hidden bg-slate-100">

        <!-- Sidebar Desktop -->
        <aside class="hidden md:flex md:flex-col md:w-64 bg-slate-900 border-r border-slate-800 text-slate-300">
            <!-- Brand -->
            <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-800 bg-slate-950">
                <img src="{{ asset('images/smpn1-ngemplak.png') }}" alt="Lambang SMP Negeri 1 Ngemplak Boyolali" class="w-9 h-11 object-contain">
                <div>
                    <h2 class="text-sm font-bold text-white leading-tight">SMPN 1 Ngemplak</h2>
                    <span class="text-xs text-blue-400 font-medium tracking-wide">Panel Pengelola</span>
                </div>
            </div>

            <!-- Nav Links -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <div class="px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                    Menu Utama
                </div>
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-sm rounded-md transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' }}">
                    Dashboard
                </a>

                <a href="{{ route('admin.profile.index') }}" class="block px-3 py-2 text-sm rounded-md transition {{ request()->routeIs('admin.profile.*') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' }}">
                    Profil Sekolah
                </a>

                <div class="pt-4 px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                    Kelola Konten
                </div>

                <a href="{{ route('admin.posts.index') }}" class="block px-3 py-2 text-sm rounded-md transition {{ request()->routeIs('admin.posts.*') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' }}">
                    Berita &amp; Pengumuman
                </a>

                <a href="{{ route('admin.activities.index') }}" class="block px-3 py-2 text-sm rounded-md transition {{ request()->routeIs('admin.activities.*') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' }}">
                    Kegiatan Sekolah
                </a>

                <a href="{{ route('admin.facilities.index') }}" class="block px-3 py-2 text-sm rounded-md transition {{ request()->routeIs('admin.facilities.*') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' }}">
                    Fasilitas Sekolah
                </a>

                <a href="{{ route('admin.teachers.index') }}" class="block px-3 py-2 text-sm rounded-md transition {{ request()->routeIs('admin.teachers.*') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' }}">
                    Data Guru &amp; Staf
                </a>

                <a href="{{ route('admin.galleries.index') }}" class="block px-3 py-2 text-sm rounded-md transition {{ request()->routeIs('admin.galleries.*') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' }}">
                    Galeri Dokumentasi
                </a>

                <a href="{{ route('admin.contact-messages.index') }}" class="block px-3 py-2 text-sm rounded-md transition {{ request()->routeIs('admin.contact-messages.*') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' }}">
                    Pesan Pengunjung
                </a>

            </nav>

            <!-- User Footer in Sidebar -->
            <div class="p-3 border-t border-slate-800 bg-slate-950">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 truncate">
                        <div class="w-8 h-8 rounded bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0">
                            {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="truncate text-xs">
                            <span class="block font-semibold text-white truncate">{{ auth()->user()->name ?? 'Admin' }}</span>
                            <span class="block text-slate-400 truncate">{{ auth()->user()->email ?? '' }}</span>
                        </div>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-2.5 py-1 text-[11px] font-semibold text-slate-300 hover:text-rose-300 hover:bg-slate-800 rounded transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Wrapper -->
        <div class="flex-1 flex flex-col overflow-hidden">

            <!-- Top Header Navbar -->
            <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-4 sm:px-6 z-10 shrink-0">
                <div class="flex items-center gap-3">
                    <button id="mobileAdminToggle" class="md:hidden px-3 py-1.5 text-xs font-semibold rounded-md border border-slate-200 text-slate-700 hover:bg-slate-100">
                        Menu
                    </button>
                    <div class="text-sm font-semibold text-slate-800">
                        @yield('header_title', 'Dashboard Panel Administrasi')
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-block px-3 py-1.5 text-xs font-semibold text-slate-700 bg-slate-50 border border-slate-200 rounded-md hover:bg-slate-100 transition">
                        Lihat Website
                    </a>

                    <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>

                    <!-- User Name & Logout -->
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-600 font-medium hidden md:inline-block">
                            {{ auth()->user()->name }}
                        </span>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 text-xs font-medium text-rose-700 bg-rose-50 border border-rose-200 rounded-md hover:bg-rose-100 transition cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Mobile Offcanvas Menu -->
            <div id="mobileAdminMenu" class="hidden md:hidden bg-slate-900 text-slate-300 border-b border-slate-800 px-4 py-3 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}">Dashboard</a>
                <a href="{{ route('admin.profile.index') }}" class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('admin.profile.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}">Profil Sekolah</a>
                <a href="{{ route('admin.posts.index') }}" class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('admin.posts.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}">Berita &amp; Pengumuman</a>
                <a href="{{ route('admin.activities.index') }}" class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('admin.activities.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}">Kegiatan Sekolah</a>
                <a href="{{ route('admin.facilities.index') }}" class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('admin.facilities.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}">Fasilitas Sekolah</a>
                <a href="{{ route('admin.teachers.index') }}" class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('admin.teachers.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}">Data Guru &amp; Staf</a>
                <a href="{{ route('admin.galleries.index') }}" class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('admin.galleries.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}">Galeri Dokumentasi</a>
                <a href="{{ route('admin.contact-messages.index') }}" class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('admin.contact-messages.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}">Pesan Pengunjung</a>
            </div>

            <!-- Main Scrollable Area -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 bg-[#edf4ff]">
                <div class="max-w-7xl mx-auto space-y-6">

                    <!-- Flash Notifications -->
                    @if(session('success'))
                        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-md text-emerald-800 text-sm font-medium">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="p-4 bg-rose-50 border border-rose-200 rounded-md text-rose-800 text-sm font-medium">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="p-4 bg-rose-50 border border-rose-200 rounded-md text-rose-800 text-sm">
                            <div class="font-semibold mb-1">Terdapat kesalahan dalam pengisian formulir:</div>
                            <ul class="list-disc list-inside space-y-1 text-xs">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Content -->
                    @yield('content')

                </div>
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('mobileAdminToggle');
            const mobileMenu = document.getElementById('mobileAdminMenu');
            if (toggleBtn && mobileMenu) {
                toggleBtn.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                });
            }
        });
    </script>
</body>
</html>
