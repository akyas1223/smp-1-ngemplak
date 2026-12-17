@extends('layouts.admin')

@section('title', 'Kelola Data Guru & Staf')
@section('header_title', 'Kelola Data Guru & Staf')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white border border-slate-200 rounded-lg p-5 shadow-xs">
        <div>
            <h1 class="text-base font-bold text-slate-900">Direktori Guru & Tenaga Kependidikan</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola data seluruh pendidik dan staf tata usaha resmi SMP Negeri 1 Ngemplak.</p>
        </div>
        <a href="{{ route('admin.teachers.create') }}" class="px-4 py-2 text-xs font-bold text-white bg-blue-600 hover:bg-blue-500 rounded-md transition shadow-xs self-start sm:self-auto">
            Tambah Guru / Staf
        </a>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white border border-slate-200 rounded-lg p-4 shadow-xs">
        <form action="{{ route('admin.teachers.index') }}" method="GET" class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <select name="type" onchange="this.form.submit()" class="px-3 py-1.5 text-xs border border-slate-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-blue-700">
                    <option value="Semua">Semua Kepegawaian</option>
                    <option value="Pimpinan" {{ request('type') === 'Pimpinan' ? 'selected' : '' }}>Pimpinan Sekolah</option>
                    <option value="Guru" {{ request('type') === 'Guru' ? 'selected' : '' }}>Guru Pendidik</option>
                    <option value="Tenaga Kependidikan" {{ request('type') === 'Tenaga Kependidikan' ? 'selected' : '' }}>Tenaga Kependidikan (TU)</option>
                </select>
            </div>

            <div class="w-full sm:w-72">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Masukkan nama, NIP, atau mata pelajaran"
                    class="w-full px-3 py-1.5 text-xs border border-slate-300 rounded-md bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </form>
    </div>

    <!-- Teachers Table -->
    <div class="bg-white border border-slate-200 rounded-lg shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead class="bg-slate-50 text-slate-700 uppercase font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3.5 w-16">Foto</th>
                        <th class="px-4 py-3.5">Nama & Gelar</th>
                        <th class="px-4 py-3.5">NIP</th>
                        <th class="px-4 py-3.5">Jabatan / Mata Pelajaran</th>
                        <th class="px-4 py-3.5">Jenis</th>
                        <th class="px-4 py-3.5 text-center w-16">Urutan</th>
                        <th class="px-4 py-3.5 text-right w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($teachers as $teacher)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3">
                                <div class="w-10 h-12 rounded bg-slate-100 overflow-hidden border border-slate-200 shrink-0">
                                    @if($teacher->photo)
                                        <img src="{{ asset('storage/' . $teacher->photo) }}" alt="{{ $teacher->name }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-900 leading-snug">{{ $teacher->name }}</div>
                                @if($teacher->email)
                                    <div class="text-[11px] text-slate-400 font-mono mt-0.5">{{ $teacher->email }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-mono text-slate-600">
                                {{ $teacher->nip ?? '-' }}
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-800">
                                {{ $teacher->position }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $teacher->type === 'Pimpinan' ? 'bg-blue-100 text-blue-900 border border-blue-200' : ($teacher->type === 'Guru' ? 'bg-emerald-100 text-emerald-900 border border-emerald-200' : 'bg-slate-100 text-slate-800 border border-slate-200') }}">
                                    {{ $teacher->type }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center font-mono text-slate-500">
                                {{ $teacher->order }}
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="px-2 py-1 rounded bg-blue-50 text-blue-700 hover:bg-blue-100 transition font-semibold">
                                    Edit
                                </a>
                                <form action="{{ route('admin.teachers.destroy', $teacher->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data guru ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1 rounded bg-rose-50 text-rose-700 hover:bg-rose-100 transition font-semibold">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-slate-400">
                                Belum ada data guru atau tenaga pendidik yang tersimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $teachers->links() }}
        </div>
    </div>

</div>
@endsection
