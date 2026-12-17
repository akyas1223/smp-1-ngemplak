<form
    action="{{ isset($facility) ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
    method="POST"
    class="space-y-5"
>
    @csrf
    @if(isset($facility))
        @method('PUT')
    @endif

    <div>
        <label for="facility-name" class="mb-1 block text-xs font-semibold text-slate-700">Nama Fasilitas <span class="text-rose-600">*</span></label>
        <input id="facility-name" type="text" name="name" value="{{ old('name', $facility->name ?? '') }}" maxlength="255" required
            class="w-full rounded-md border border-slate-300 px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-700"
            placeholder="Masukkan nama fasilitas sekolah">
    </div>

    <div>
        <label for="facility-description" class="mb-1 block text-xs font-semibold text-slate-700">Deskripsi</label>
        <textarea id="facility-description" name="description" rows="5" maxlength="5000"
            class="w-full rounded-md border border-slate-300 px-3 py-2 text-xs leading-relaxed focus:outline-none focus:ring-2 focus:ring-blue-700"
            placeholder="Jelaskan fasilitas secara ringkas dan resmi.">{{ old('description', $facility->description ?? '') }}</textarea>
    </div>

    <div>
        <label for="facility-order" class="mb-1 block text-xs font-semibold text-slate-700">Urutan Tampil</label>
        <input id="facility-order" type="number" name="sort_order" value="{{ old('sort_order', $facility->sort_order ?? '') }}" min="0"
            class="w-full rounded-md border border-slate-300 px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-700"
            placeholder="Kosongkan untuk menempatkan di urutan terakhir">
    </div>

    <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
        <a href="{{ route('admin.facilities.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800">Batal</a>
        <button type="submit" class="rounded-md bg-blue-600 px-5 py-2 text-xs font-bold text-white hover:bg-blue-500">
            {{ isset($facility) ? 'Simpan Perubahan' : 'Simpan' }}
        </button>
    </div>
</form>
