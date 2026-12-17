<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $profiles = DB::table('school_profiles')
            ->where('address', 'like', '%Sleman%')
            ->orWhere('address', 'like', '%Yogyakarta%')
            ->get();

        foreach ($profiles as $profile) {
            DB::table('school_profiles')
                ->where('id', $profile->id)
                ->update([
                    'npsn' => $profile->npsn === '20401148' ? 'Belum diisi' : $profile->npsn,
                    'address' => 'Kecamatan Ngemplak, Kabupaten Boyolali, Jawa Tengah',
                    'phone' => null,
                    'whatsapp' => null,
                    'email' => null,
                    'maps_embed' => null,
                    'history' => 'SMP Negeri 1 Ngemplak berada di Kecamatan Ngemplak, Kabupaten Boyolali, Jawa Tengah. Informasi mengenai sejarah, prestasi, dan fasilitas sekolah dapat diperbarui melalui panel admin setelah diverifikasi oleh pihak sekolah.',
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void {}
};
