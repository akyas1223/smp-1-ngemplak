@extends('layouts.admin')

@section('title', 'Tambah Guru / Staf')
@section('header_title', 'Tambah Data Guru & Tenaga Kependidikan')

@section('content')
<div class="max-w-3xl space-y-6">

    <!-- Top Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.teachers.index') }}" class="text-xs font-semibold text-slate-600 hover:text-blue-600 transition">
            Kembali ke Daftar Guru &amp; Staf
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white border border-slate-200 rounded-lg p-6 sm:p-8 shadow-xs">
        <form action="{{ route('admin.teachers.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Nama & Gelar -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap beserta Gelar <span class="text-rose-600">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-700 focus:outline-none"
                        placeholder="Nama lengkap beserta gelar, misalnya Siti Rahayu, M.Pd.">
                </div>

                <!-- NIP -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Induk Pegawai (NIP)</label>
                    <input type="text" name="nip" value="{{ old('nip') }}"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md font-mono focus:ring-2 focus:ring-blue-700 focus:outline-none"
                        placeholder="Contoh: 19800101 200501 1 001">
                </div>

                <!-- Jenis Kepegawaian -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori Kepegawaian <span class="text-rose-600">*</span></label>
                    <select name="type" required class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-700 focus:outline-none bg-white">
                        <option value="Guru" {{ old('type') === 'Guru' ? 'selected' : '' }}>Guru Pendidik</option>
                        <option value="Pimpinan" {{ old('type') === 'Pimpinan' ? 'selected' : '' }}>Pimpinan Sekolah</option>
                        <option value="Tenaga Kependidikan" {{ old('type') === 'Tenaga Kependidikan' ? 'selected' : '' }}>Tenaga Kependidikan (TU / Staf)</option>
                    </select>
                </div>

                <!-- Jabatan / Mata Pelajaran -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jabatan / Mata Pelajaran <span class="text-rose-600">*</span></label>
                    <input type="text" name="position" value="{{ old('position') }}" required
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-700 focus:outline-none"
                        placeholder="Contoh: Guru Mata Pelajaran Matematika">
                    <span class="mt-1 block text-[11px] text-slate-400">Teks ini akan tampil sebagai label bidang pada direktori publik.</span>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Email Kedinasan</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md font-mono focus:ring-2 focus:ring-blue-700 focus:outline-none"
                        placeholder="nama.lengkap@smpn1ngemplak.sch.id">
                </div>

                <!-- Urutan Tampilan -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Urutan Tampilan</label>
                    <input type="number" name="order" value="{{ old('order', 10) }}"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md font-mono focus:ring-2 focus:ring-blue-700 focus:outline-none">
                    <span class="text-[10px] text-slate-400 mt-0.5 block">Angka lebih kecil tampil lebih awal.</span>
                </div>
            </div>

            <!-- Upload Foto Profil -->
            <div class="pt-2 border-t border-slate-100">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Unggah Pasfoto Formal</label>
                <div class="mb-2 h-32 w-24 overflow-hidden rounded-md border border-slate-300 bg-slate-100">
                    <img id="teacher-photo-preview" hidden alt="Pratinjau pasfoto guru" class="h-full w-full object-cover">
                </div>
                <input type="file" name="photo" accept="image/*" data-image-preview="teacher-photo-preview"
                    class="text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <span class="block text-[11px] text-slate-400 mt-1">Disarankan rasio 3:4 atau 4:5. Maksimal 2 MB.</span>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.teachers.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800 transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold rounded-md shadow-xs transition cursor-pointer">
                    Simpan Data Guru
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
