<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin - SMP Negeri 1 Ngemplak</title>
    <link rel="icon" type="image/png" href="{{ asset('images/smpn1-ngemplak.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative flex min-h-screen items-center justify-center overflow-x-hidden bg-gradient-to-br from-blue-50 via-slate-50 to-indigo-100 p-4 font-sans text-slate-800">
    <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-blue-200/40 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-28 -right-20 h-80 w-80 rounded-full bg-indigo-200/50 blur-3xl" aria-hidden="true"></div>

    <main class="relative z-10 w-full max-w-md py-6">
        <div class="overflow-hidden rounded-2xl border border-white/80 bg-white shadow-xl shadow-blue-900/10">
            <header class="bg-gradient-to-br from-blue-600 to-blue-800 px-7 py-8 text-center text-white">
                <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-2xl border border-white/25 bg-white/15 shadow-inner">
                    <img src="{{ asset('images/smpn1-ngemplak.png') }}" alt="Lambang SMP Negeri 1 Ngemplak Boyolali" class="h-14 w-14 object-contain">
                </div>
                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-blue-100">Sistem Administrasi Sekolah</p>
                <h1 class="mt-2 text-xl font-bold tracking-tight sm:text-2xl">Masuk ke Panel Admin</h1>
                <p class="mt-1.5 text-sm text-blue-100">SMP Negeri 1 Ngemplak · Boyolali</p>
            </header>

            <div class="space-y-5 px-6 py-7 sm:px-8">

                @if(session('success'))
                    <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-md">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-3 bg-rose-50 border border-rose-200 text-rose-800 text-xs rounded-md">
                        @foreach($errors->all() as $err)
                            <p>{{ $err }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Alamat Email
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                            class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-3 text-sm transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-100"
                            placeholder="nama@sekolah.sch.id">
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required autocomplete="current-password"
                                class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-3 pr-12 text-sm transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-100"
                                placeholder="••••••••">
                            <button type="button" id="passwordToggle" aria-label="Tampilkan kata sandi" aria-pressed="false" aria-controls="password"
                                class="absolute inset-y-0 right-0 inline-flex w-12 items-center justify-center rounded-r-lg text-slate-500 transition hover:text-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-blue-500">
                                <svg id="passwordLockIcon" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 0 1 8 0v3"/>
                                </svg>
                                <svg id="passwordUnlockIcon" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true" hidden>
                                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 0 1 7.5-2"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full cursor-pointer rounded-lg bg-blue-600 px-4 py-3 text-sm font-bold text-white shadow-md shadow-blue-600/20 transition duration-150 hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">
                        Masuk
                    </button>
                </form>
            </div>

            <footer class="border-t border-slate-100 bg-slate-50/80 px-6 py-4 text-center text-[11px] text-slate-500">
                Akses terbatas untuk pengelola sekolah
            </footer>
        </div>
    </main>
    <script>
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordLockIcon = document.getElementById('passwordLockIcon');
        const passwordUnlockIcon = document.getElementById('passwordUnlockIcon');

        passwordToggle.addEventListener('click', function() {
            const isVisible = passwordInput.type === 'text';
            passwordInput.type = isVisible ? 'password' : 'text';
            passwordToggle.setAttribute('aria-pressed', String(!isVisible));
            passwordToggle.setAttribute('aria-label', isVisible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
            passwordLockIcon.hidden = !isVisible;
            passwordUnlockIcon.hidden = isVisible;
        });
    </script>
</body>
</html>
