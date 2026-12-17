@extends('layouts.admin')

@section('title', 'Kelola Fasilitas Sekolah')
@section('header_title', 'Kelola Fasilitas Sekolah')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 rounded-lg border border-slate-200 bg-white p-5 shadow-xs sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-base font-bold text-slate-900">Daftar Fasilitas Sekolah</h1>
            <p class="mt-0.5 text-xs text-slate-500">Kelola nama, deskripsi, dan urutan fasilitas yang tampil di halaman profil.</p>
        </div>
        <a href="{{ route('admin.facilities.create') }}" class="self-start rounded-md bg-blue-600 px-4 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-blue-500 sm:self-auto">
            Tambah Fasilitas
        </a>
    </div>

    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-xs">
                <thead class="border-b border-slate-200 bg-slate-50 font-semibold uppercase text-slate-700">
                    <tr>
                        <th class="w-20 px-4 py-3.5">Urutan</th>
                        <th class="px-4 py-3.5">Nama Fasilitas</th>
                        <th class="px-4 py-3.5">Deskripsi</th>
                        <th class="w-32 px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($facilities as $facility)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-mono text-slate-500">{{ $facility->sort_order }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $facility->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $facility->description ?: '—' }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <a href="{{ route('admin.facilities.edit', $facility) }}" class="rounded bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700 hover:bg-blue-100">Edit</a>
                                <form action="{{ route('admin.facilities.destroy', $facility) }}" method="POST" class="inline" onsubmit="return confirm('Hapus fasilitas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-12 text-center text-slate-500">
                                Belum ada fasilitas. Tambahkan fasilitas agar tampil di halaman profil sekolah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($facilities->hasPages())
            <div class="border-t border-slate-100 p-4">{{ $facilities->links() }}</div>
        @endif
    </div>
</div>
@endsection
