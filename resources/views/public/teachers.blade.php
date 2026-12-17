@extends('layouts.app')

@section('title', 'Direktori Guru & Tenaga Kependidikan')

@section('content')
<div class="wrap py-14 sm:py-16">
    <div class="grid grid-cols-2 gap-x-5 gap-y-10 md:grid-cols-3 lg:grid-cols-4">
        @forelse($teachers as $teacher)
            @php $hasSubject = $teacher->type === 'Guru' || str_contains(strtolower($teacher->position), 'guru '); @endphp
            <div>
                <div class="thumb aspect-[4/5]">
                    @if($teacher->photo)
                        <img src="{{ asset('storage/' . $teacher->photo) }}" alt="{{ $teacher->name }}">
                    @endif
                </div>
                <p class="tag mt-4">{{ $teacher->type }}</p>
                <h3 class="mt-1 font-serif text-lg font-semibold leading-snug text-ink">{{ $teacher->name }}</h3>
                <p class="mt-1 text-sm text-muted">
                    <span class="text-xs">{{ $hasSubject ? 'Mata pelajaran / bidang' : 'Jabatan' }}</span><br>
                    {{ $teacher->position }}
                </p>
                <p class="mt-2 text-xs text-muted/80">
                    {{ $teacher->nip ? 'NIP. ' . $teacher->nip : 'Pegawai SMPN 1 Ngemplak' }}
                </p>
                @if($teacher->email)
                    <p class="truncate text-xs text-muted/80">{{ $teacher->email }}</p>
                @endif
            </div>
        @empty
            <p class="py-16 text-center text-sm text-muted col-span-full">Tidak ada data guru atau tenaga pendidik yang sesuai.</p>
        @endforelse
    </div>

    <div class="mt-14">{{ $teachers->links() }}</div>
</div>
@endsection