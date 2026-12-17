<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\Post;
use App\Models\SchoolFacility;
use App\Models\SchoolProfile;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Generate local sample image assets
        $this->generateSampleAssets();

        // 2. Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@smpn1ngemplak.sch.id'],
            [
                'name' => 'Administrator SMPN 1 Ngemplak',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // 3. School Profile
        SchoolProfile::truncate();
        SchoolProfile::create([
            'school_name' => 'SMP Negeri 1 Ngemplak',
            'npsn' => 'Belum diisi',
            'accreditation' => 'A',
            'status' => 'Negeri',
            'principal_name' => 'Drs. H. Bambang Sutrisno, M.Pd.',
            'principal_nip' => '19680512 199303 1 008',
            'principal_photo' => 'teachers/principal.svg',
            'welcome_speech' => "Assalamu'alaikum Warahmatullahi Wabarakatuh,\nSalam Sejahtera, Om Swastiastu, Namo Buddhaya, Salam Kebajikan.\n\nPuji syukur kita panjatkan ke hadirat Tuhan Yang Maha Esa atas limpahan rahmat dan karunia-Nya, sehingga website resmi SMP Negeri 1 Ngemplak ini dapat hadir sebagai media informasi, komunikasi, dan akuntabilitas publik bagi seluruh pemangku kepentingan pendidikan.\n\nDi era percepatan transformasi digital saat ini, keterbukaan informasi dan kemudahan akses layanan pendidikan merupakan komitmen mendasar kami. SMP Negeri 1 Ngemplak senantiasa berikhtiar menyelenggarakan ekosistem pembelajaran yang bermutu tinggi, berlandaskan penguatan Profil Pelajar Pancasila, pembiasaan budi pekerti luhur, penguasaan sains teknologi, serta pelestarian budaya adiluhung bangsa.\n\nKami mengundang orang tua siswa, alumni, dan masyarakat luas untuk bersama-sama mengawal dan mendukung putra-putri kita agar tumbuh menjadi generasi yang berintegritas, mandiri, adaptif, serta berwawasan global. Semoga portal ini memberikan manfaat nyata bagi kemajuan almamater tercinta.\n\nWassalamu'alaikum Warahmatullahi Wabarakatuh.",
            'vision' => 'Terwujudnya Peserta Didik yang Berakhlak Mulia, Unggul dalam Prestasi, Berwawasan Iptek, Berkarakter Pancasila, dan Berbudaya Lingkungan.',
            'mission' => "1. Menumbuhkembangkan penghayatan dan pengamalan ajaran agama dalam perilaku nyata sehari-hari di lingkungan sekolah maupun masyarakat.\n2. Menyelenggarakan proses pembelajaran berkualitas, mendalam, dan berpusat pada murid melalui Kurikulum Merdeka yang kontekstual dan adaptif.\n3. Memfasilitasi pengembangan minat, bakat, kepemimpinan, dan potensi keolahragaan serta seni peserta didik menuju prestasi tingkat regional dan nasional.\n4. Membekali peserta didik dengan kecakapan literasi digital, penalaran kritis, riset sains terapan, serta kemahiran berbahasa asing.\n5. Mewujudkan lingkungan sekolah yang aman, sehat, inklusif, ramah anak, dan berkomitmen pada konservasi sumber daya alam secara berkelanjutan.",
            'history' => "SMP Negeri 1 Ngemplak berada di Kecamatan Ngemplak, Kabupaten Boyolali, Jawa Tengah. Informasi mengenai sejarah, prestasi, dan fasilitas sekolah dapat diperbarui melalui panel admin setelah diverifikasi oleh pihak sekolah.",
            'address' => 'Kecamatan Ngemplak, Kabupaten Boyolali, Jawa Tengah',
            'phone' => null,
            'whatsapp' => null,
            'email' => null,
            'maps_embed' => null,
            'facebook' => null,
            'instagram' => 'https://instagram.com/smpn1ngemplak',
            'youtube' => null,
            'tiktok' => null,
            'facilities' => [
                ['name' => 'Laboratorium Komputer & CBT', 'desc' => 'Dua laboratorium berkapasitas 80 unit komputer berkecepatan tinggi dengan jaringan serat optik untuk Asesmen Nasional dan pembelajaran TIK.'],
                ['name' => 'Perpustakaan "Widya Pustaka"', 'desc' => 'Koleksi ribuan buku fisik, ensiklopedia, jurnal, dan e-library dengan ruang baca berpendingin udara dan pojok literasi digital.'],
                ['name' => 'Laboratorium IPA Terpadu', 'desc' => 'Fasilitas praktikum Fisika, Kimia, dan Biologi dengan instrumen mikroskop digital, kit optik, dan lemari asam berstandar keselamatan tinggi.'],
                ['name' => 'Gelanggang Olahraga & Lapangan Upacara', 'desc' => 'Lapangan cor semen serbaguna untuk olahraga basket, bola voli, bulutangkis, futsal, serta pelaksanaan upacara bendera mingguan.'],
                ['name' => 'Musholla "Al-Ikhlas"', 'desc' => 'Sarana ibadah yang bersih dan representatif untuk pembiasaan shalat dhuha, shalat dhuhur berjamaah, dan kegiatan pesantren kilat.'],
                ['name' => 'Ruang Seni & Karawitan', 'desc' => 'Studio kesenian berlantai karpet yang dilengkapi seperangkat Gamelan Pelog-Slendro lengkap, alat musik modern, dan sound system latihan.'],
                ['name' => 'Unit Kesehatan Sekolah (UKS)', 'desc' => 'Ruang pertolongan pertama dengan 4 tempat tidur rawat terpisah putra/putri, didampingi pembina UKS dan tenaga medis puskesmas mitra.'],
                ['name' => 'Kantin Sehat Ramah Lingkungan', 'desc' => 'Kawasan kuliner sekolah binaan Dinas Kesehatan yang menyajikan jajanan bebas 5P (pengawet, pewarna, perasa, pemanis buatan, pengenyal).']
            ],
            'student_count' => 864,
            'teacher_count' => 54,
            'class_count' => 24,
            'accreditation_score' => 96,
        ]);

        SchoolFacility::truncate();
        foreach (SchoolProfile::firstOrFail()->facilities ?? [] as $index => $facility) {
            SchoolFacility::create([
                'name' => $facility['name'],
                'description' => $facility['desc'] ?? $facility['description'] ?? null,
                'sort_order' => $index,
            ]);
        }

        // 4. Teachers & Staff
        Teacher::truncate();
        $teachersData = [
            [
                'name' => 'Drs. H. Bambang Sutrisno, M.Pd.',
                'nip' => '19680512 199303 1 008',
                'position' => 'Kepala Sekolah',
                'type' => 'Pimpinan',
                'photo' => 'teachers/principal.svg',
                'email' => 'kepsek@smpn1ngemplak.sch.id',
                'order' => 1,
            ],
            [
                'name' => 'Hj. Nurul Hidayati, M.Pd.',
                'nip' => '19740215 199802 2 003',
                'position' => 'Wakil Kepala Sekolah Bidang Kurikulum / Guru Bahasa Indonesia',
                'type' => 'Pimpinan',
                'photo' => 'teachers/teacher-1.svg',
                'email' => 'nurul.h@smpn1ngemplak.sch.id',
                'order' => 2,
            ],
            [
                'name' => 'Agus Riyanto, S.Pd., M.Eng.',
                'nip' => '19790820 200501 1 009',
                'position' => 'Wakil Kepala Sekolah Bidang Kesiswaan / Guru Matematika',
                'type' => 'Pimpinan',
                'photo' => 'teachers/teacher-2.svg',
                'email' => 'agus.riyanto@smpn1ngemplak.sch.id',
                'order' => 3,
            ],
            [
                'name' => 'Sri Wahyuni, S.Pd.',
                'nip' => '19821104 200801 2 014',
                'position' => 'Guru Ilmu Pengetahuan Alam (IPA Terpadu)',
                'type' => 'Guru',
                'photo' => 'teachers/teacher-3.svg',
                'email' => 'sri.wahyuni@smpn1ngemplak.sch.id',
                'order' => 4,
            ],
            [
                'name' => 'Tri Hartanto, S.Pd.',
                'nip' => '19850614 201001 1 018',
                'position' => 'Guru Ilmu Pengetahuan Sosial (IPS)',
                'type' => 'Guru',
                'photo' => 'teachers/teacher-4.svg',
                'email' => 'tri.hartanto@smpn1ngemplak.sch.id',
                'order' => 5,
            ],
            [
                'name' => 'Endang Sulistyowati, S.Pd.',
                'nip' => '19870322 201101 2 015',
                'position' => 'Guru Bahasa Inggris',
                'type' => 'Guru',
                'photo' => 'teachers/teacher-5.svg',
                'email' => 'endang.s@smpn1ngemplak.sch.id',
                'order' => 6,
            ],
            [
                'name' => 'Muhammad Ridwan, S.Ag., M.S.I.',
                'nip' => '19770918 200312 1 004',
                'position' => 'Guru Pendidikan Agama Islam & Budi Pekerti',
                'type' => 'Guru',
                'photo' => 'teachers/teacher-6.svg',
                'email' => 'm.ridwan@smpn1ngemplak.sch.id',
                'order' => 7,
            ],
            [
                'name' => 'Danang Prasetyo, S.Kom.',
                'nip' => '19910405 201903 1 007',
                'position' => 'Guru Informatika & Pembina Ekstrakurikuler Robotika',
                'type' => 'Guru',
                'photo' => 'teachers/teacher-7.svg',
                'email' => 'danang.p@smpn1ngemplak.sch.id',
                'order' => 8,
            ],
            [
                'name' => 'Rina Kartika, S.Pd.',
                'nip' => '19930812 202012 2 019',
                'position' => 'Guru Seni Budaya & Keterampilan',
                'type' => 'Guru',
                'photo' => 'teachers/teacher-8.svg',
                'email' => 'rina.kartika@smpn1ngemplak.sch.id',
                'order' => 9,
            ],
            [
                'name' => 'Joko Susilo, S.Pd.Jas.',
                'nip' => '19890217 201503 1 003',
                'position' => 'Guru Pendidikan Jasmani, Olahraga & Kesehatan (PJOK)',
                'type' => 'Guru',
                'photo' => 'teachers/teacher-9.svg',
                'email' => 'joko.susilo@smpn1ngemplak.sch.id',
                'order' => 10,
            ],
            [
                'name' => 'Dwi Retnowati, S.Psi.',
                'nip' => '19901026 201801 2 011',
                'position' => 'Guru Bimbingan dan Konseling (BK)',
                'type' => 'Guru',
                'photo' => 'teachers/teacher-10.svg',
                'email' => 'dwi.retno@smpn1ngemplak.sch.id',
                'order' => 11,
            ],
            [
                'name' => 'Siti Fatimah, A.Md.',
                'nip' => '19810309 200604 2 017',
                'position' => 'Kepala Urusan Tata Usaha (TU)',
                'type' => 'Tenaga Kependidikan',
                'photo' => 'teachers/teacher-11.svg',
                'email' => 'tu@smpn1ngemplak.sch.id',
                'order' => 12,
            ],
        ];

        foreach ($teachersData as $t) {
            Teacher::create($t);
        }

        // 5. Posts (Berita & Pengumuman)
        Post::truncate();
        $postsData = [
            [
                'title' => 'SMP Negeri 1 Ngemplak Raih Prestasi di Olimpiade Sains Nasional',
                'slug' => 'smp-negeri-1-ngemplak-raih-prestasi-osn',
                'category' => 'Berita',
                'excerpt' => 'Siswa SMP Negeri 1 Ngemplak mengikuti Olimpiade Sains Nasional tingkat kabupaten.',
                'content' => "<p>Siswa SMP Negeri 1 Ngemplak mengikuti Olimpiade Sains Nasional (OSN) jenjang SMP tingkat kabupaten. Rincian hasil dan prestasi dapat diperbarui setelah dikonfirmasi oleh pihak sekolah.</p>

<p>Pihak sekolah memberikan apresiasi kepada peserta didik dan guru pembimbing yang mendukung kegiatan tersebut.</p>

<blockquote>Informasi hasil kegiatan akan disampaikan setelah diverifikasi oleh pihak sekolah.</blockquote>

<p>Informasi peserta dan hasil kompetisi dapat dilengkapi melalui panel admin.</p>

<p>Berita ini merupakan contoh konten awal. Silakan ganti dengan informasi kegiatan resmi sekolah.</p>",
                'thumbnail' => 'posts/post-1.svg',
                'is_published' => true,
                'published_at' => now()->subDays(2),
                'views' => 342,
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Pengumuman Jadwal Asesmen Sumatif Akhir Semester (ASAS) Genap Tahun Ajaran 2025/2026',
                'slug' => 'pengumuman-jadwal-asesmen-sumatif-akhir-semester-genap',
                'category' => 'Pengumuman',
                'excerpt' => 'Diberitahukan kepada seluruh peserta didik kelas VII, VIII, dan IX beserta wali murid mengenai petunjuk teknis dan jadwal pelaksanaan ASAS Genap 2025/2026.',
                'content' => "<p>Nomor: 421.3/284/SMP.01/2026<br>Hal: Pemberitahuan Pelaksanaan Asesmen Sumatif Akhir Semester (ASAS) Genap</p>

<p>Yth. Bapak/Ibu Orang Tua / Wali Murid Kelas VII, VIII, dan IX<br>SMP Negeri 1 Ngemplak<br>di Tempat</p>

<p>Dengan hormat,<br>Dalam rangka evaluasi pencapaian kompetensi pembelajaran peserta didik semester genap Tahun Ajaran 2025/2026, kami sampaikan informasi penting terkait agenda pelaksanaan Asesmen Sumatif Akhir Semester (ASAS) sebagai berikut:</p>

<ol>
  <li><strong>Waktu Pelaksanaan:</strong> Senin, 2 Juni 2026 s.d. Selasa, 10 Juni 2026.</li>
  <li><strong>Metode Pelaksanaan:</strong> Berbasis Komputer dan Smartphone (CBT) di laboratorium komputer sekolah secara bertahap (sesi terjadwal).</li>
  <li><strong>Syarat Keikutsertaan:</strong>
    <ul>
      <li>Kehadiran tatap muka pembelajaran minimal 85% pada semester genap.</li>
      <li>Telah menyelesaikan seluruh tugas terstruktur mata pelajaran.</li>
      <li>Membawa kartu peserta ujian yang telah dicap resmi oleh panitia.</li>
    </ul>
  </li>
  <li><strong>Jadwal Ujian Susulan:</strong> Diberikan khusus bagi peserta didik yang berhalangan hadir karena sakit (dengan surat keterangan dokter resmi) pada tanggal 12 - 13 Juni 2026.</li>
</ol>

<p>Kami menghimbau kepada Bapak/Ibu Wali Murid untuk senantiasa mendampingi dan memantau pola belajar serta kesehatan putra-putri di rumah selama masa asesmen berlangsung. Demikian pemberitahuan ini kami sampaikan, atas perhatian dan kerjasama yang baik kami ucapkan terima kasih.</p>",
                'thumbnail' => 'posts/post-2.svg',
                'is_published' => true,
                'published_at' => now()->subDays(4),
                'views' => 588,
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Peringatan Hari Pendidikan Nasional: Gelar Karya P5 dan Pameran Kewirausahaan Siswa',
                'slug' => 'peringatan-hardiknas-gelar-karya-p5-dan-pameran-kewirausahaan',
                'category' => 'Berita',
                'excerpt' => 'Semarak Hardiknas diisi dengan pameran karya inovasi ramah lingkungan P5, bazar kuliner tradisional, dan pertunjukan sendratari nusantara oleh siswa.',
                'content' => "<p><strong>NGEMPLAK</strong> — Halaman utama SMP Negeri 1 Ngemplak tampak semarak dengan aneka dekorasi bernuansa budaya nusantara pada perayaan Hari Pendidikan Nasional (Hardiknas). Acara tahunan ini dipadukan dengan Gelar Karya Projek Penguatan Profil Pelajar Pancasila (P5) yang mengusung tema <em>\"Gaya Hidup Berkelanjutan dan Kewirausahaan Berbasis Kearifan Lokal\"</em>.</p>

<p>Kegiatan diawali dengan upacara bendera dan pembacaan amanat Menteri Pendidikan mengenai pembelajaran dan pemajuan kebudayaan nasional.</p>

<p>Setelah upacara usai, panggung apresiasi dibuka dengan penampilan Sendratari Kolosal yang dibawakan oleh 40 penari gabungan ekstrakurikuler tari dan karawitan sekolah. Suasana kian meriah tatkala para orang tua murid dan tamu undangan berkeliling meninjau lebih dari 24 stan pameran kewirausahaan siswa.</p>

<p>Beragam produk karya kreatif dipamerkan, antara lain batik ecoprint berbahan dedaunan lokal lereng Merapi, kerajinan daur ulang plastik bernilai guna, lilin aromaterapi dari minyak jelantah terfiltrasi, serta aneka penganan tradisional sehat seperti tiwul modern, klepon ubi ungu, dan jamu rempah seduh instan.</p>

<p>Koordinator Tim P5 Sekolah, Hj. Nurul Hidayati, M.Pd., menjelaskan bahwa kegiatan ini bertujuan melatih soft skills murid secara nyata, mencakup kepemimpinan, gotong royong, kreativitas, dan literasi finansial. Seluruh keuntungan penjualan produk bazar didonasikan untuk program kepedulian sosial santunan anak yatim sekolah.</p>",
                'thumbnail' => 'posts/post-3.svg',
                'is_published' => true,
                'published_at' => now()->subDays(7),
                'views' => 419,
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Informasi Penerimaan Peserta Didik Baru (PPDB) Jalur Zonasi dan Prestasi Tahun 2026',
                'slug' => 'informasi-ppdb-jalur-zonasi-prestasi-2026',
                'category' => 'Pengumuman',
                'excerpt' => 'Sosialisasi petunjuk teknis alur pendaftaran, persyaratan berkas, kuota rombongan belajar, dan jadwal PPDB SMP Negeri 1 Ngemplak tahun ajaran baru.',
                'content' => "<p>Informasi Penerimaan Peserta Didik Baru (PPDB) SMP Negeri 1 Ngemplak tahun pelajaran 2026/2027 akan diperbarui setelah jadwal dan ketentuan resmi dari dinas pendidikan setempat tersedia.</p>

<h3>1. Kuota Daya Tampung</h3>
<p>Total kuota penerimaan peserta didik baru tahun ini adalah sebanyak <strong>256 siswa</strong> yang terbagi ke dalam <strong>8 Rombongan Belajar (Rombel)</strong>, dengan rincian jalur seleksi sebagai berikut:</p>
<ul>
  <li>Jalur Zonasi Radius & Wilayah: 55%</li>
  <li>Jalur Afirmasi (Keluarga Ekonomi Kurang Mampu & Disabilitas): 15%</li>
  <li>Jalur Perpindahan Tugas Orang Tua / Guru: 5%</li>
  <li>Jalur Prestasi Akademik & Non-Akademik: 25%</li>
</ul>

<h3>2. Persyaratan Umum Dokumen</h3>
<ol>
  <li>Surat Keterangan Lulus (SKL) asli dari SD/MI asal.</li>
  <li>Fotokopi Akta Kelahiran dan Kartu Keluarga (KK) yang diterbitkan minimal 1 tahun sebelum tanggal pendaftaran.</li>
  <li>Sertifikat / Piagam Kejuaraan asli yang telah dilegalisasi (bagi pendaftar Jalur Prestasi).</li>
  <li>Bukti kepemilikan Kartu Indonesia Pintar (KIP) / PKH aktif (bagi pendaftar Jalur Afirmasi).</li>
</ol>

<h3>3. Alur dan Layanan Helpdesk</h3>
<p>Untuk jadwal, persyaratan, kuota, dan tautan pendaftaran, silakan menunggu pengumuman resmi sekolah.</p>",
                'thumbnail' => 'posts/post-4.svg',
                'is_published' => true,
                'published_at' => now()->subDays(11),
                'views' => 925,
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Kegiatan Literasi Siswa SMP Negeri 1 Ngemplak',
                'slug' => 'kegiatan-literasi-smp-negeri-1-ngemplak',
                'category' => 'Berita',
                'excerpt' => 'Kegiatan literasi untuk mendukung minat baca dan keterampilan menulis siswa.',
                'content' => "<p>Kegiatan literasi di SMP Negeri 1 Ngemplak mendukung minat baca dan keterampilan menulis siswa.</p>

<p>Rincian kegiatan, narasumber, dan dokumentasi dapat dilengkapi oleh pengelola sekolah melalui panel admin.</p>",
                'thumbnail' => 'posts/post-5.svg',
                'is_published' => true,
                'published_at' => now()->subDays(15),
                'views' => 276,
                'author_id' => $admin->id,
            ],
        ];

        foreach ($postsData as $p) {
            Post::create($p);
        }

        // 6. Galleries
        Gallery::truncate();
        $galleriesData = [
            [
                'title' => 'Upacara Peringatan Hari Sumpah Pemuda & Bulan Bahasa',
                'category' => 'Upacara & Peringatan',
                'description' => 'Pelaksanaan apel bendera peringatan Hari Sumpah Pemuda yang dirangkaikan dengan deklarasi komitmen integritas pelajar dan literasi kebangsaan.',
                'image' => 'galleries/gallery-1.svg',
                'activity_date' => now()->subDays(18)->format('Y-m-d'),
            ],
            [
                'title' => 'Gelar Karya Projek Penguatan Profil Pelajar Pancasila (P5)',
                'category' => 'Kegiatan Sekolah',
                'description' => 'Dokumentasi stand bazar produk ecoprint, olahan pangan sehat lereng Merapi, dan panggung apresiasi bakat seni siswa kelas VII dan VIII.',
                'image' => 'galleries/gallery-2.svg',
                'activity_date' => now()->subDays(25)->format('Y-m-d'),
            ],
            [
                'title' => 'Simulasi Tanggap Bencana & Edukasi Mitigasi Erupsi Merapi BPBD',
                'category' => 'Kegiatan Sekolah',
                'description' => 'Latihan kesiapsiagaan darurat bencana dan jalur evakuasi sekolah.',
                'image' => 'galleries/gallery-3.svg',
                'activity_date' => now()->subDays(32)->format('Y-m-d'),
            ],
            [
                'title' => 'Kejuaraan Bola Basket Antar Pelajar SMP',
                'category' => 'Prestasi',
                'description' => 'Momen penyerahan piala dan medali emas tim bola basket putra SMPN 1 Ngemplak dalam turnamen invitasi bola basket tingkat provinsi.',
                'image' => 'galleries/gallery-4.svg',
                'activity_date' => now()->subDays(40)->format('Y-m-d'),
            ],
            [
                'title' => 'Latihan Rutin Karawitan & Tari Tradisional Sanggar Sekolah',
                'category' => 'Ekstrakurikuler',
                'description' => 'Aktivitas ekstrakurikuler seni karawitan Jawa di ruang studio seni sekolah dalam rangka persiapan festival seni pelajar nusantara.',
                'image' => 'galleries/gallery-5.svg',
                'activity_date' => now()->subDays(48)->format('Y-m-d'),
            ],
            [
                'title' => 'Praktikum Uji Zat Makanan & Mikroskop Sel Laboratorium IPA',
                'category' => 'Fasilitas',
                'description' => 'Siswa kelas VIII melakukan pengamatan struktur jaringan tumbuhan dan pengujian kandungan vitamin di laboratorium IPA terpadu.',
                'image' => 'galleries/gallery-6.svg',
                'activity_date' => now()->subDays(55)->format('Y-m-d'),
            ],
        ];

        foreach ($galleriesData as $g) {
            Gallery::create($g);
        }
    }

    /**
     * Generate visual SVG files for teachers, posts, and galleries
     */
    protected function generateSampleAssets(): void
    {
        $basePublic = public_path('storage');
        $baseStorage = storage_path('app/public');

        File::ensureDirectoryExists("{$baseStorage}/teachers");
        File::ensureDirectoryExists("{$baseStorage}/posts");
        File::ensureDirectoryExists("{$baseStorage}/galleries");
        File::ensureDirectoryExists(public_path('images'));

        // Principal Avatar
        $principalSvg = $this->renderTeacherSvg('Drs. H. Bambang Sutrisno, M.Pd.', 'Kepala Sekolah', '#1e3a8a', '#1e40af');
        File::put("{$baseStorage}/teachers/principal.svg", $principalSvg);
        File::put(public_path('images/principal.svg'), $principalSvg);

        // Teacher Avatars
        $colors = [
            ['#0f766e', '#115e59'],
            ['#1e3a8a', '#1d4ed8'],
            ['#854d0e', '#713f12'],
            ['#374151', '#1f2937'],
            ['#166534', '#14532d'],
            ['#4338ca', '#3730a3'],
            ['#991b1b', '#7f1d1d'],
            ['#0369a1', '#075985'],
            ['#581c87', '#3b0764'],
            ['#047857', '#065f46'],
            ['#334155', '#1e293b'],
        ];

        for ($i = 1; $i <= 11; $i++) {
            $c = $colors[($i - 1) % count($colors)];
            $svg = $this->renderTeacherSvg("Guru & Tenaga Pendidik", "SMPN 1 Ngemplak", $c[0], $c[1], $i);
            File::put("{$baseStorage}/teachers/teacher-{$i}.svg", $svg);
        }

        // Post Thumbnails
        $postThemes = [
            ['Olimpiade Sains Nasional', 'Prestasi Akademik Sains & Matematika', '#1e3a8a', '#3b82f6'],
            ['Jadwal Asesmen Semester', 'Pengumuman Resmi ASAS Genap 2026', '#0f766e', '#14b8a6'],
            ['Gelar Karya P5 Hardiknas', 'Inovasi Siswa & Pameran Budaya', '#15803d', '#22c55e'],
            ['Informasi PPDB 2026', 'Jalur dan jadwal menunggu pengumuman resmi', '#b45309', '#f59e0b'],
            ['Studi Literasi Balai Bahasa', 'Pengembangan Jurnalistik Siswa', '#4338ca', '#6366f1'],
        ];

        foreach ($postThemes as $idx => $theme) {
            $num = $idx + 1;
            $svg = $this->renderArticleSvg($theme[0], $theme[1], $theme[2], $theme[3], "0{$num}");
            File::put("{$baseStorage}/posts/post-{$num}.svg", $svg);
        }

        // Gallery Photos
        $galleryThemes = [
            ['Upacara Sumpah Pemuda', 'Lapangan Utama SMPN 1 Ngemplak', '#1e3a8a'],
            ['Gelar Karya P5', 'Bazar Ecoprint & Pentas Seni', '#166534'],
            ['Simulasi Mitigasi Bencana', 'Edukasi Kesiapsiagaan BPBD', '#b91c1c'],
            ['Juara Turnamen Basket', 'Penyerahan Medali Kejuaraan Pelajar', '#d97706'],
            ['Sanggar Karawitan', 'Pelestarian Seni Tradisional Jawa', '#6b21a8'],
            ['Laboratorium IPA Terpadu', 'Praktikum Mikroskopik & Biologi', '#0e7490'],
        ];

        foreach ($galleryThemes as $idx => $theme) {
            $num = $idx + 1;
            $svg = $this->renderGallerySvg($theme[0], $theme[1], $theme[2], "G0{$num}");
            File::put("{$baseStorage}/galleries/gallery-{$num}.svg", $svg);
        }
    }

    protected function renderTeacherSvg(string $name, string $role, string $bg1, string $bg2, int $seed = 0): string
    {
        $initials = 'G';
        $words = explode(' ', $name);
        if (count($words) >= 2) {
            $initials = mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1);
        }

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 480" width="400" height="480">
  <defs>
    <linearGradient id="bgGrad" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#f8fafc"/>
      <stop offset="100%" stop-color="#e2e8f0"/>
    </linearGradient>
    <linearGradient id="suitGrad" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="{$bg1}"/>
      <stop offset="100%" stop-color="{$bg2}"/>
    </linearGradient>
  </defs>

  <!-- Clean Studio Backdrop -->
  <rect width="400" height="480" fill="url(#bgGrad)"/>
  
  <!-- Subtle Architectural Arch Graphic -->
  <path d="M 50 480 Q 200 120 350 480" fill="none" stroke="#cbd5e1" stroke-width="2" stroke-dasharray="6 4"/>
  <circle cx="200" cy="180" r="110" fill="#ffffff" stroke="#cbd5e1" stroke-width="1.5"/>

  <!-- Official Avatar Silhouette (Formal Suit & Tie / Blazer) -->
  <!-- Suit Body -->
  <path d="M 90 480 C 90 350, 140 280, 200 280 C 260 280, 310 350, 310 480 Z" fill="url(#suitGrad)"/>
  
  <!-- White Formal Shirt Collar -->
  <polygon points="200,280 170,320 200,360 230,320" fill="#ffffff"/>
  
  <!-- Formal Tie -->
  <polygon points="196,325 204,325 206,420 200,435 194,420" fill="#b91c1c"/>
  
  <!-- Suit Lapels -->
  <polygon points="160,285 192,360 170,360 140,300" fill="{$bg2}"/>
  <polygon points="240,285 208,360 230,360 260,300" fill="{$bg2}"/>

  <!-- ID Lanyard / Pin -->
  <rect x="145" y="375" width="22" height="30" rx="3" fill="#ffffff" stroke="#94a3b8" stroke-width="1"/>
  <rect x="149" y="380" width="14" height="6" fill="#1e3a8a"/>

  <!-- Head / Hair Silhouette -->
  <ellipse cx="200" cy="195" rx="55" ry="65" fill="#fcd34d"/>
  <!-- Hair / Peci / Jilbab styled contour -->
  <path d="M 140 185 C 140 125, 260 125, 260 185 C 260 205, 250 160, 200 155 C 150 160, 140 205, 140 185 Z" fill="#1e293b"/>
  <!-- Glasses / Eyes hint for character -->
  <ellipse cx="180" cy="195" rx="12" ry="10" fill="none" stroke="#334155" stroke-width="2"/>
  <ellipse cx="220" cy="195" rx="12" ry="10" fill="none" stroke="#334155" stroke-width="2"/>
  <line x1="192" y1="195" x2="208" y2="195" stroke="#334155" stroke-width="2"/>

  <!-- Friendly smile -->
  <path d="M 188 225 Q 200 235 212 225" fill="none" stroke="#92400e" stroke-width="2" stroke-linecap="round"/>

  <!-- Badge at bottom with institutional label -->
  <rect x="40" y="425" width="320" height="36" rx="6" fill="#ffffff" stroke="#cbd5e1" stroke-width="1"/>
  <text x="200" y="448" fill="#1e3a8a" font-family="'Plus Jakarta Sans', Arial, sans-serif" font-weight="700" font-size="12" text-anchor="middle" letter-spacing="0.5">
    SMP NEGERI 1 NGEMPLAK
  </text>
</svg>
SVG;
    }

    protected function renderArticleSvg(string $title, string $subtitle, string $c1, string $c2, string $tag): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 450" width="800" height="450">
  <defs>
    <linearGradient id="artGrad{$tag}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$c1}"/>
      <stop offset="100%" stop-color="{$c2}"/>
    </linearGradient>
    <pattern id="grid{$tag}" width="30" height="30" patternUnits="userSpaceOnUse">
      <path d="M 30 0 L 0 0 0 30" fill="none" stroke="#ffffff" stroke-width="0.75" opacity="0.1"/>
    </pattern>
  </defs>

  <!-- Deep Academic Background -->
  <rect width="800" height="450" fill="url(#artGrad{$tag})"/>
  <rect width="800" height="450" fill="url(#grid{$tag})"/>

  <!-- Diagonal Geometric Accents -->
  <polygon points="500,0 800,0 800,450 650,450" fill="#ffffff" opacity="0.05"/>
  <circle cx="700" cy="120" r="160" fill="#ffffff" opacity="0.06"/>

  <!-- Top Institutional Bar -->
  <rect x="50" y="40" width="160" height="28" rx="4" fill="#ffffff" opacity="0.2"/>
  <text x="130" y="58" fill="#ffffff" font-family="'Plus Jakarta Sans', Arial, sans-serif" font-weight="700" font-size="12" text-anchor="middle" letter-spacing="1">
    DOKUMENTASI #{$tag}
  </text>

  <!-- Embellished Book/Award Emblem -->
  <g transform="translate(620, 240)">
    <circle cx="50" cy="50" r="50" fill="#ffffff" opacity="0.15"/>
    <path d="M 30 60 C 40 50, 48 52, 50 56 C 52 52, 60 50, 70 60 L 70 75 C 60 65, 52 67, 50 71 C 48 67, 40 65, 30 75 Z" fill="#ffffff"/>
  </g>

  <!-- Headline Content Container -->
  <rect x="50" y="240" width="560" height="150" rx="8" fill="#0f172a" opacity="0.45"/>
  <text x="75" y="295" fill="#facc15" font-family="'Plus Jakarta Sans', Arial, sans-serif" font-weight="800" font-size="24">
    {$title}
  </text>
  <text x="75" y="340" fill="#e2e8f0" font-family="'Plus Jakarta Sans', Arial, sans-serif" font-weight="500" font-size="16">
    {$subtitle}
  </text>
  <text x="75" y="370" fill="#94a3b8" font-family="'Plus Jakarta Sans', Arial, sans-serif" font-weight="600" font-size="12" letter-spacing="1.5">
    PORTAL RESMI • SMP NEGERI 1 NGEMPLAK SLEMAN
  </text>
</svg>
SVG;
    }

    protected function renderGallerySvg(string $title, string $place, string $color, string $code): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 700 480" width="700" height="480">
  <defs>
    <linearGradient id="galGrad{$code}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#1e293b"/>
      <stop offset="100%" stop-color="{$color}"/>
    </linearGradient>
  </defs>

  <rect width="700" height="480" fill="url(#galGrad{$code})"/>

  <!-- Camera / Frame Icon in center -->
  <g transform="translate(290, 150)" opacity="0.25">
    <rect x="0" y="20" width="120" height="90" rx="14" fill="#ffffff"/>
    <polygon points="35,20 45,0 75,0 85,20" fill="#ffffff"/>
    <circle cx="60" cy="65" r="28" fill="#1e293b"/>
    <circle cx="60" cy="65" r="20" fill="#ffffff"/>
    <circle cx="95" cy="38" r="6" fill="#facc15"/>
  </g>

  <!-- Border line -->
  <rect x="25" y="25" width="650" height="430" rx="8" fill="none" stroke="#ffffff" stroke-width="1.5" opacity="0.3"/>

  <!-- Lower Panel -->
  <rect x="25" y="340" width="650" height="115" rx="0 0 8 8" fill="#090d16" opacity="0.75"/>
  <text x="50" y="380" fill="#ffffff" font-family="'Plus Jakarta Sans', Arial, sans-serif" font-weight="700" font-size="20">
    {$title}
  </text>
  <text x="50" y="415" fill="#93c5fd" font-family="'Plus Jakarta Sans', Arial, sans-serif" font-weight="500" font-size="14">
    Lokasi: {$place}
  </text>
  <text x="645" y="415" fill="#64748b" font-family="'Plus Jakarta Sans', Arial, sans-serif" font-weight="600" font-size="13" text-anchor="end">
    {$code} • SMPN 1 NGEMPLAK
  </text>
</svg>
SVG;
    }
}
