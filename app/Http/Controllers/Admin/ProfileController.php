<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = SchoolProfile::firstOrCreate([], [
            'school_name' => 'SMP Negeri 1 Ngemplak',
            'npsn' => 'Belum diisi',
            'accreditation' => 'A',
            'status' => 'Negeri',
            'principal_name' => 'Drs. H. Bambang Sutrisno, M.Pd.',
            'welcome_speech' => 'Sambutan kepala sekolah...',
            'vision' => 'Visi sekolah...',
            'mission' => "1. Misi 1\n2. Misi 2",
            'address' => 'Kecamatan Ngemplak, Kabupaten Boyolali, Jawa Tengah',
        ]);

        return view('admin.profile.index', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = SchoolProfile::firstOrFail();

        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:255'],
            'npsn' => ['required', 'string', 'max:50'],
            'accreditation' => ['required', 'string', 'max:10'],
            'status' => ['required', 'string', 'max:50'],
            'principal_name' => ['required', 'string', 'max:255'],
            'principal_nip' => ['nullable', 'string', 'max:50'],
            'welcome_speech' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'history' => ['nullable', 'string'],
            'address' => ['required', 'string'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:100'],
            'maps_embed' => ['nullable', 'string'],
            'facebook' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'youtube' => ['nullable', 'url', 'max:255'],
            'tiktok' => ['nullable', 'url', 'max:255'],
            'student_count' => ['nullable', 'integer', 'min:0'],
            'teacher_count' => ['nullable', 'integer', 'min:0'],
            'class_count' => ['nullable', 'integer', 'min:0'],
            'accreditation_score' => ['required', 'integer', 'min:0', 'max:100'],
            'principal_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
        ]);

        if ($request->hasFile('principal_photo')) {
            // Delete old photo if exists and stored in public disk
            if ($profile->principal_photo && Storage::disk('public')->exists($profile->principal_photo)) {
                Storage::disk('public')->delete($profile->principal_photo);
            }
            $validated['principal_photo'] = $request->file('principal_photo')->store('teachers', 'public');
        }

        $profile->update($validated);

        return redirect()->route('admin.profile.index')
            ->with('success', 'Profil sekolah berhasil diperbarui.');
    }
}
