@extends('layouts.admin')

@section('title', 'Kelola Profil Sekolah')
@section('header_title', 'Pengaturan & Profil Sekolah')

@section('content')
<div class="space-y-6">

    <!-- Top Action Info -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white border border-slate-200 rounded-lg p-5 shadow-xs">
        <div>
            <h1 class="text-base font-bold text-slate-900">Perbarui Data Profil Sekolah</h1>
            <p class="text-xs text-slate-500 mt-0.5">Data di bawah ini terhubung langsung dengan halaman Beranda, Profil Sekolah, Kontak, dan Footer website publik.</p>
        </div>
        <a href="{{ route('profile') }}" target="_blank" class="px-3 py-2 text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 rounded-md hover:bg-blue-100 transition self-start sm:self-auto">
            Pratinjau Halaman Profil Publik
        </a>
    </div>

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Bagian 1: Identitas Sekolah -->
        <div class="bg-white border border-slate-200 rounded-lg p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900 border-b border-slate-100 pb-2">
                1. Identitas &amp; Status Akreditasi
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Resmi Sekolah</label>
                    <input type="text" name="school_name" value="{{ old('school_name', $profile->school_name) }}" required
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Pokok Sekolah Nasional (NPSN)</label>
                    <input type="text" name="npsn" value="{{ old('npsn', $profile->npsn) }}" required
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md font-mono focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status Sekolah</label>
                    <input type="text" name="status" value="{{ old('status', $profile->status) }}" required
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Peringkat Akreditasi</label>
                    <input type="text" name="accreditation" value="{{ old('accreditation', $profile->accreditation) }}" required
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md font-bold text-emerald-700 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nilai Skor Akreditasi (Skala 100)</label>
                    <input type="number" name="accreditation_score" value="{{ old('accreditation_score', $profile->accreditation_score) }}" required min="0" max="100"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md font-mono focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>
        </div>

        <!-- Bagian 2: Kepala Sekolah & Sambutan -->
        <div class="bg-white border border-slate-200 rounded-lg p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900 border-b border-slate-100 pb-2">
                2. Data Kepala Sekolah &amp; Teks Sambutan
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Foto Kepala Sekolah -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Foto Formal Kepala Sekolah</label>
                    <div class="w-32 h-40 rounded-md overflow-hidden bg-slate-100 border border-slate-300 mb-2">
                        <img id="principal-photo-preview" @if($profile->principal_photo) src="{{ asset('storage/' . $profile->principal_photo) }}" @else hidden @endif alt="Pratinjau foto kepala sekolah" class="w-full h-full object-cover">
                    </div>
                    <input type="file" name="principal_photo" accept="image/*" data-image-preview="principal-photo-preview"
                        class="text-xs text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <span class="block text-[10px] text-slate-400 mt-1">Format: JPG, PNG, WEBP, SVG (Maks. 2 MB)</span>
                </div>

                <!-- Info & NIP -->
                <div class="md:col-span-2 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap beserta Gelar</label>
                        <input type="text" name="principal_name" value="{{ old('principal_name', $profile->principal_name) }}" required
                            class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Induk Pegawai (NIP)</label>
                        <input type="text" name="principal_nip" value="{{ old('principal_nip', $profile->principal_nip) }}"
                            class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md font-mono focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                </div>

                <!-- Text Sambutan -->
                <div class="col-span-full">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Teks Sambutan Kepala Sekolah</label>
                    <textarea name="welcome_speech" rows="8" required
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none leading-relaxed">{{ old('welcome_speech', $profile->welcome_speech) }}</textarea>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Teks ini tampil di Beranda dan Halaman Profil Sekolah.</span>
                </div>
            </div>
        </div>

        <!-- Bagian 3: Visi, Misi & Sejarah -->
        <div class="bg-white border border-slate-200 rounded-lg p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900 border-b border-slate-100 pb-2">
                3. Visi, Misi &amp; Sejarah Sekolah
            </h2>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Visi Sekolah</label>
                    <textarea name="vision" rows="3" required
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('vision', $profile->vision) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Misi Sekolah (Poin-poin)</label>
                    <textarea name="mission" rows="6" required
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none leading-relaxed">{{ old('mission', $profile->mission) }}</textarea>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Tuliskan tiap butir misi diawali angka 1, 2, 3...</span>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Sejarah Singkat Sekolah</label>
                    <textarea name="history" rows="6"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none leading-relaxed">{{ old('history', $profile->history) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Bagian 4: Informasi Kontak, Media Sosial & Peta -->
        <div class="bg-white border border-slate-200 rounded-lg p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900 border-b border-slate-100 pb-2">
                4. Informasi Kontak, Alamat, Media Sosial &amp; Peta
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="col-span-full">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="2" required
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('address', $profile->address) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Telepon Kantor</label>
                    <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md font-mono focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email Resmi Sekolah</label>
                    <input type="email" name="email" value="{{ old('email', $profile->email) }}"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md font-mono focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tautan Facebook</label>
                    <input type="url" name="facebook" value="{{ old('facebook', $profile->facebook) }}" placeholder="https://facebook.com/..."
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tautan Instagram</label>
                    <input type="url" name="instagram" value="{{ old('instagram', $profile->instagram) }}" placeholder="https://instagram.com/..."
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tautan YouTube</label>
                    <input type="url" name="youtube" value="{{ old('youtube', $profile->youtube) }}" placeholder="https://youtube.com/..."
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tautan TikTok</label>
                    <input type="url" name="tiktok" value="{{ old('tiktok', $profile->tiktok) }}" placeholder="https://www.tiktok.com/@akun"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div class="col-span-full">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">URL Embed Google Maps (iframe src)</label>
                    <input type="text" name="maps_embed" value="{{ old('maps_embed', $profile->maps_embed) }}"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-md font-mono focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="https://www.google.com/maps/embed?pb=...">
                </div>
            </div>
        </div>

        <!-- Submit Button Bar -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold rounded-md shadow-xs transition cursor-pointer">
                Simpan Perubahan Profil
            </button>
        </div>
    </form>

</div>
@endsection
