@extends('layouts.app')

@section('title', 'Kontak & Lokasi')

@section('content')
<div class="wrap grid gap-10 py-14 sm:py-16 lg:grid-cols-2 lg:gap-14">

    <section>
        <h2 class="h-serif text-2xl">Kirim pesan</h2>

        @if(session('success'))
            <div class="mt-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="mt-5 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
                <p class="font-semibold">Pesan belum dapat dikirim:</p>
                <ul class="mt-1 list-inside list-disc space-y-0.5">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('contact.store') }}" method="POST" class="mt-6 space-y-5">
            @csrf
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="contact-name" class="label">Nama lengkap</label>
                    <input id="contact-name" type="text" name="name" value="{{ old('name') }}" maxlength="150" required placeholder="Nama Anda" class="field">
                </div>
                <div>
                    <label for="contact-detail" class="label">Email / nomor telepon</label>
                    <input id="contact-detail" type="text" name="contact" value="{{ old('contact') }}" maxlength="255" required placeholder="Untuk kami hubungi kembali" class="field">
                </div>
            </div>
            <div>
                <label for="contact-message" class="label">Pesan</label>
                <textarea id="contact-message" name="message" rows="6" maxlength="5000" required placeholder="Tulis pertanyaan atau permohonan informasi Anda." class="field">{{ old('message') }}</textarea>
            </div>
            <button type="submit" class="btn-primary cursor-pointer">Kirim pesan</button>
        </form>
    </section>

    <section>
        <div class="flex items-baseline justify-between gap-4">
            <h2 class="h-serif text-2xl">Lokasi</h2>
            <a href="https://maps.google.com/?q=SMP+Negeri+1+Ngemplak+Boyolali" target="_blank" rel="noopener" class="link-more">Buka di Google Maps &rarr;</a>
        </div>
        <div class="mt-6 h-96 overflow-hidden rounded-lg border border-line bg-brand-soft lg:h-[calc(100%-3.5rem)] lg:min-h-96">
            <iframe src="{{ $profile->maps_embed ?: 'https://www.google.com/maps?q=SMP+Negeri+1+Ngemplak+Boyolali&output=embed' }}"
                class="h-full w-full border-0" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                title="Peta Lokasi SMP Negeri 1 Ngemplak Boyolali"></iframe>
        </div>
    </section>
</div>
@endsection