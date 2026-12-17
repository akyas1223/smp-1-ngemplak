@extends('layouts.admin')

@section('title', 'Edit Kegiatan Sekolah')
@section('header_title', 'Perbarui Prestasi / Ekstrakurikuler')

@section('content')
<div class="max-w-3xl">
    <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
        <form action="{{ route('admin.activities.update', $activity) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="activity-type" class="mb-1 block text-xs font-semibold text-slate-700">Jenis Kegiatan <span class="text-rose-600">*</span></label>
                <select id="activity-type" name="type" required class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-700">
                    <option value="Prestasi" {{ old('type', $activity->type) === 'Prestasi' ? 'selected' : '' }}>Prestasi</option>
                    <option value="Ekstrakurikuler" {{ old('type', $activity->type) === 'Ekstrakurikuler' ? 'selected' : '' }}>Ekstrakurikuler</option>
                </select>
            </div>

            <div>
                <label for="activity-title" class="mb-1 block text-xs font-semibold text-slate-700">Judul <span class="text-rose-600">*</span></label>
                <input id="activity-title" type="text" name="title" value="{{ old('title', $activity->title) }}" maxlength="255" required
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-700">
            </div>

            <div>
                <label for="activity-description" class="mb-1 block text-xs font-semibold text-slate-700">Deskripsi</label>
                <textarea id="activity-description" name="description" rows="5" maxlength="5000"
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-xs leading-relaxed focus:outline-none focus:ring-2 focus:ring-blue-700">{{ old('description', $activity->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="activity-date" class="mb-1 block text-xs font-semibold text-slate-700">Tanggal</label>
                    <input id="activity-date" type="date" name="activity_date" value="{{ old('activity_date', $activity->activity_date?->format('Y-m-d')) }}"
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-700">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Pratinjau Foto</label>
                    <div class="mb-2 aspect-video overflow-hidden rounded-md bg-slate-100">
                        <img id="activity-image-preview" @if($activity->image) src="{{ asset('storage/' . $activity->image) }}" @else hidden @endif alt="Pratinjau foto kegiatan" class="h-full w-full object-cover">
                    </div>
                    <label for="activity-image" class="mb-1 block text-xs font-semibold text-slate-700">Ganti Foto (Opsional)</label>
                    <input id="activity-image" type="file" name="image" accept="image/jpeg,image/png,image/webp" data-image-preview="activity-image-preview"
                        class="w-full text-xs text-slate-600 file:mr-2 file:rounded file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-blue-700">
                    <span class="mt-1 block text-[10px] text-slate-400">JPG, PNG, atau WEBP; maksimal 3 MB.</span>
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
                <a href="{{ route('admin.activities.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800">Batal</a>
                <button type="submit" class="rounded-md bg-blue-600 px-5 py-2 text-xs font-bold text-white hover:bg-blue-500">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
