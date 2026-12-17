@extends('layouts.app')

@section('title', 'Profil Sekolah')

@section('content')
<section id="sambutan" class="section">
    <div class="wrap grid items-start gap-10 md:grid-cols-12 md:gap-14">
        <div class="md:col-span-4">
            <div class="aspect-[4/5] overflow-hidden rounded-xl bg-slate-100">
                @if($profile->principal_photo)
                    <img src="{{ asset('storage/' . $profile->principal_photo) }}" alt="{{ $profile->principal_name }}" class="h-full w-full object-cover">
                @endif
            </div>
            <p class="mt-4 font-semibold text-slate-900">{{ $profile->principal_name }}</p>
            <p class="text-sm text-slate-500">Kepala Sekolah</p>
            @if($profile->principal_nip)
                <p class="mt-1 text-xs text-slate-400">NIP. {{ $profile->principal_nip }}</p>
            @endif
        </div>
        <div class="md:col-span-8">
            <p class="eyebrow">Sambutan Kepala Sekolah</p>
            <h2 class="section-title mt-3">Selamat datang di SMP Negeri 1 Ngemplak</h2>
            <p class="mt-6 line-clamp-8 whitespace-pre-line text-base leading-8 text-slate-600">{{ $profile->welcome_speech ?: 'Selamat datang di website resmi SMP Negeri 1 Ngemplak.' }}</p>
        </div>
    </div>
</section>

<section class="section border-y border-slate-200 bg-white">
    <div class="wrap">
        <div class="section-heading">
            <h2 class="section-title">Visi &amp; Misi</h2>
        </div>
        <div class="grid gap-6 lg:grid-cols-2">
            <article class="card p-6 sm:p-8">
                <p class="eyebrow">Visi</p>
                <p class="mt-4 text-lg font-medium leading-8 text-slate-800">{{ $profile->vision }}</p>
            </article>
            <article class="card p-6 sm:p-8">
                <p class="eyebrow">Misi</p>
                <div class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $profile->mission }}</div>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="section-heading">
            <h2 class="section-title">Identitas Sekolah</h2>
        </div>
        <div class="card overflow-hidden">
            @php
                $identity = array_filter([
                    'Nama Sekolah' => $profile->school_name,
                    'NPSN' => $profile->npsn,
                    'Status' => $profile->status,
                    'Akreditasi' => $profile->accreditation,
                    'Alamat' => $profile->address,
                    'Telepon' => $profile->phone,
                    'Email' => $profile->email,
                ], fn ($value) => !in_array($value, [null, '', 'Belum diisi', 'Belum tersedia'], true));
            @endphp
            <dl class="divide-y divide-slate-200">
                @foreach($identity as $label => $value)
                    <div class="grid gap-1 px-5 py-4 sm:grid-cols-3 sm:px-6">
                        <dt class="text-sm font-medium text-slate-500">{{ $label }}</dt>
                        <dd class="text-sm font-medium text-slate-900 sm:col-span-2">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>

@if($facilities->isNotEmpty())
<section class="section border-t border-slate-200 bg-white">
    <div class="wrap">
        <div class="section-heading">
            <h2 class="section-title">Fasilitas Sekolah</h2>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($facilities as $facility)
                <article class="card p-5">
                    <h3 class="font-semibold text-slate-900">{{ $facility->name }}</h3>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
