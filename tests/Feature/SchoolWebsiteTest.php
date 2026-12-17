<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\Post;
use App\Models\SchoolFacility;
use App\Models\SchoolActivity;
use App\Models\SchoolProfile;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_is_accessible_and_contains_school_identity(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('SMP Negeri 1 Ngemplak');
        $response->assertSee('Kabupaten Boyolali, Jawa Tengah');
        $response->assertSee('images/smpn1-ngemplak.png');
        $response->assertSee('images/sekolah-ngemplak.webp');
        $response->assertDontSee('Kabupaten Sleman');
        $response->assertDontSee('Yogyakarta');
        $response->assertDontSee('Masuk Admin');
        $response->assertSee('Bersama Membangun Lingkungan Belajar yang Bermakna');
        $response->assertDontSee('Sekolah Berkarakter, Berprestasi');
        $response->assertDontSee('Sambutan Kepala Sekolah</p>', false);
    }

    public function test_profile_page_is_accessible(): void
    {
        $response = $this->get('/profil');
        $response->assertStatus(200);
        $response->assertSee('Visi dan Misi Sekolah');
        $response->assertSee('Nomor Pokok Sekolah Nasional (NPSN)');
        $response->assertSee('Laboratorium Komputer & CBT');
    }

    public function test_teachers_page_is_accessible(): void
    {
        $response = $this->get('/guru');
        $response->assertStatus(200);
        $response->assertSee('Direktori Guru & Tenaga Kependidikan');
        $response->assertSee('Mata Pelajaran / Bidang');
        $response->assertSee('Guru Ilmu Pengetahuan Alam (IPA Terpadu)');
    }

    public function test_posts_page_is_accessible(): void
    {
        $response = $this->get('/berita');
        $response->assertStatus(200);
        $response->assertSee('Berita', false);
        $response->assertDontSee('bg-blue-900 text-white border-b border-blue-950 py-10 sm:py-14', false);
    }

    public function test_post_detail_page_is_accessible(): void
    {
        $post = Post::where('is_published', true)->first();
        $this->assertNotNull($post);

        $response = $this->get('/berita/' . $post->slug);
        $response->assertStatus(200);
        $response->assertSee($post->title);
    }

    public function test_public_news_does_not_display_or_increment_view_counts(): void
    {
        $post = Post::where('is_published', true)->firstOrFail();
        $viewsBeforeRequest = $post->views;

        $this->get('/berita')
            ->assertOk()
            ->assertDontSee('dilihat')
            ->assertDontSee('Dilihat');

        $this->get('/berita/' . $post->slug)
            ->assertOk()
            ->assertDontSee('Dilihat')
            ->assertDontSee('dilihat');

        $this->assertSame($viewsBeforeRequest, $post->fresh()->views);
    }

    public function test_admin_can_create_update_and_delete_school_facilities(): void
    {
        $admin = User::where('email', 'admin@smpn1ngemplak.sch.id')->firstOrFail();
        $this->actingAs($admin);

        $this->get('/admin/facilities')
            ->assertOk()
            ->assertSee('Daftar Fasilitas Sekolah');
        $this->get('/admin/facilities/create')
            ->assertOk()
            ->assertSee('Tambah Fasilitas Sekolah');

        $this->post('/admin/facilities', [
            'name' => 'Ruang Multimedia',
            'description' => 'Ruang untuk kegiatan pembelajaran berbasis multimedia.',
            'sort_order' => 2,
        ])->assertRedirect('/admin/facilities');

        $facility = SchoolFacility::where('name', 'Ruang Multimedia')->firstOrFail();
        $this->get('/admin/facilities/' . $facility->id . '/edit')
            ->assertOk()
            ->assertSee('Ruang Multimedia');
        $this->get('/profil')->assertSee('Ruang Multimedia');

        $this->put('/admin/facilities/' . $facility->id, [
            'name' => 'Ruang Multimedia Sekolah',
            'description' => 'Ruang pembelajaran multimedia.',
            'sort_order' => 3,
        ])->assertRedirect('/admin/facilities');

        $this->assertDatabaseHas('school_facilities', [
            'id' => $facility->id,
            'name' => 'Ruang Multimedia Sekolah',
            'sort_order' => 3,
        ]);

        $this->delete('/admin/facilities/' . $facility->id)
            ->assertRedirect('/admin/facilities');
        $this->assertDatabaseMissing('school_facilities', ['id' => $facility->id]);
    }

    public function test_gallery_page_is_accessible(): void
    {
        $galleryTitles = Gallery::pluck('title');
        $response = $this->get('/galeri?kategori=Prestasi');
        $response->assertStatus(200);
        $response->assertSee('Galeri Foto Dokumentasi Sekolah');
        $response->assertDontSee('Semua Album');
        foreach ($galleryTitles as $title) {
            $response->assertSee($title);
        }
        $response->assertDontSee('bg-blue-900 text-white border-b border-blue-950 py-10 sm:py-14', false);
    }

    public function test_achievement_and_extracurricular_pages_show_their_own_content(): void
    {
        $achievement = SchoolActivity::create([
            'type' => 'Prestasi',
            'title' => 'Juara Olimpiade Sains',
            'description' => 'Prestasi tingkat kabupaten.',
        ]);
        $extracurricular = SchoolActivity::create([
            'type' => 'Ekstrakurikuler',
            'title' => 'Pramuka',
            'description' => 'Kegiatan kepramukaan sekolah.',
        ]);

        $this->get('/prestasi')
            ->assertOk()
            ->assertSee($achievement->title)
            ->assertDontSee($extracurricular->title);

        $this->get('/ekstrakurikuler')
            ->assertOk()
            ->assertSee($extracurricular->title)
            ->assertDontSee($achievement->title);
    }

    public function test_contact_page_is_accessible(): void
    {
        $response = $this->get('/kontak');
        $response->assertStatus(200);
        $response->assertSee('Hubungi SMP Negeri 1 Ngemplak');
        $response->assertSee('Kabupaten Boyolali');
        $response->assertDontSee('Yogyakarta');
        $response->assertDontSee('6281229876543');
    }

    public function test_public_contact_message_is_saved_and_visible_to_admin(): void
    {
        $response = $this->post('/kontak', [
            'name' => 'Rina Wulandari',
            'contact' => 'rina@example.test',
            'message' => 'Permohonan informasi jadwal penerimaan peserta didik baru.',
        ]);

        $response->assertRedirect('/kontak');
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Rina Wulandari',
            'contact' => 'rina@example.test',
            'message' => 'Permohonan informasi jadwal penerimaan peserta didik baru.',
        ]);

        $admin = User::where('email', 'admin@smpn1ngemplak.sch.id')->first();
        $this->actingAs($admin)
            ->get('/admin/pesan-pengunjung')
            ->assertOk()
            ->assertSee('Rina Wulandari')
            ->assertSee('rina@example.test')
            ->assertSee('Permohonan informasi jadwal penerimaan peserta didik baru.');
    }

    public function test_unauthenticated_user_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/admin/login');
        $this->get('/admin/pesan-pengunjung')->assertRedirect('/admin/login');
        $this->get('/admin/activities')->assertRedirect('/admin/login');
        $this->get('/admin/facilities')->assertRedirect('/admin/login');
    }

    public function test_admin_login_view_is_accessible(): void
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
        $response->assertSee('Masuk ke Panel Admin');
        $response->assertDontSee('Informasi Akun Default Administrator');
        $response->assertDontSee('admin@smpn1ngemplak.sch.id');
        $response->assertDontSee('password123');
        $response->assertDontSee('Kembali ke Portal Publik');
        $response->assertDontSee('Ingat Sesi Masuk');
        $response->assertSee('Tampilkan kata sandi');
    }

    public function test_admin_can_login_with_default_credentials(): void
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@smpn1ngemplak.sch.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();
    }

    public function test_authenticated_admin_can_view_all_admin_panels(): void
    {
        $admin = User::where('email', 'admin@smpn1ngemplak.sch.id')->first();
        $this->assertNotNull($admin);

        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/profil')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/posts')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/activities')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/facilities')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/teachers')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/galleries')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/pesan-pengunjung')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/dashboard')->assertDontSee('Total Pembaca Warta');
    }

    public function test_admin_can_create_post(): void
    {
        $admin = User::where('email', 'admin@smpn1ngemplak.sch.id')->first();

        $response = $this->actingAs($admin)->post('/admin/posts', [
            'title' => 'Uji Coba Berita Baru',
            'category' => 'Berita',
            'excerpt' => 'Ringkasan singkat uji coba berita baru',
            'content' => 'Konten lengkap berita baru yang dibuat oleh admin.',
            'is_published' => '1',
        ]);

        $response->assertRedirect('/admin/posts');
        $this->assertDatabaseHas('posts', [
            'title' => 'Uji Coba Berita Baru',
            'category' => 'Berita',
        ]);
    }

    public function test_admin_can_create_teacher(): void
    {
        $admin = User::where('email', 'admin@smpn1ngemplak.sch.id')->first();

        $response = $this->actingAs($admin)->post('/admin/teachers', [
            'name' => 'Budi Santoso, S.Pd.',
            'nip' => '19850101 201001 1 005',
            'position' => 'Guru Bahasa Jawa',
            'type' => 'Guru',
            'email' => 'budi@smpn1ngemplak.sch.id',
            'order' => 15,
        ]);

        $response->assertRedirect('/admin/teachers');
        $this->assertDatabaseHas('teachers', [
            'name' => 'Budi Santoso, S.Pd.',
            'position' => 'Guru Bahasa Jawa',
        ]);
    }

    public function test_admin_can_create_gallery(): void
    {
        $admin = User::where('email', 'admin@smpn1ngemplak.sch.id')->first();

        $file = \Illuminate\Http\UploadedFile::fake()->create('test_event.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($admin)->post('/admin/galleries', [
            'title' => 'Lomba Melukis Pelajar',
            'description' => 'Dokumentasi perlombaan melukis',
            'activity_date' => now()->format('Y-m-d'),
            'image' => $file,
        ]);

        $response->assertRedirect('/admin/galleries');
        $this->assertDatabaseHas('galleries', [
            'title' => 'Lomba Melukis Pelajar',
            'category' => 'Dokumentasi Sekolah',
        ]);
    }

    public function test_admin_can_create_school_activity(): void
    {
        $admin = User::where('email', 'admin@smpn1ngemplak.sch.id')->first();

        $this->actingAs($admin)
            ->get('/admin/activities/create')
            ->assertOk()
            ->assertSee('Jenis Kegiatan');

        $response = $this->actingAs($admin)->post('/admin/activities', [
            'type' => 'Ekstrakurikuler',
            'title' => 'Klub Sains',
            'description' => 'Wadah pengembangan minat sains peserta didik.',
            'activity_date' => now()->format('Y-m-d'),
        ]);

        $response->assertRedirect('/admin/activities');
        $this->assertDatabaseHas('school_activities', [
            'type' => 'Ekstrakurikuler',
            'title' => 'Klub Sains',
        ]);

        $activity = SchoolActivity::where('title', 'Klub Sains')->firstOrFail();
        $this->actingAs($admin)
            ->get('/admin/activities/' . $activity->id . '/edit')
            ->assertOk()
            ->assertSee('Perbarui Prestasi / Ekstrakurikuler');

        $this->put('/admin/activities/' . $activity->id, [
            'type' => 'Ekstrakurikuler',
            'title' => 'Klub Sains Sekolah',
            'description' => 'Kegiatan pengembangan minat sains peserta didik.',
            'activity_date' => now()->format('Y-m-d'),
        ])->assertRedirect('/admin/activities');

        $this->assertDatabaseHas('school_activities', [
            'id' => $activity->id,
            'title' => 'Klub Sains Sekolah',
        ]);
    }

    public function test_admin_can_update_profile(): void
    {
        $admin = User::where('email', 'admin@smpn1ngemplak.sch.id')->first();

        $response = $this->actingAs($admin)->put('/admin/profil', [
            'school_name' => 'SMP Negeri 1 Ngemplak Boyolali',
            'npsn' => 'Belum diisi',
            'accreditation' => 'A',
            'status' => 'Negeri',
            'principal_name' => 'Drs. H. Bambang Sutrisno, M.Pd.',
            'principal_nip' => '19680512 199303 1 008',
            'welcome_speech' => 'Sambutan yang diperbarui...',
            'vision' => 'Visi sekolah yang diperbarui...',
            'mission' => "1. Misi satu\n2. Misi dua",
            'address' => 'Kecamatan Ngemplak, Kabupaten Boyolali, Jawa Tengah',
            'student_count' => 870,
            'teacher_count' => 55,
            'class_count' => 24,
            'accreditation_score' => 97,
            'tiktok' => 'https://www.tiktok.com/@smpn1ngemplak',
        ]);

        $response->assertRedirect('/admin/profil');
        $this->assertDatabaseHas('school_profiles', [
            'school_name' => 'SMP Negeri 1 Ngemplak Boyolali',
            'student_count' => 870,
            'tiktok' => 'https://www.tiktok.com/@smpn1ngemplak',
        ]);

        $this->get('/')
            ->assertSee('aria-label="TikTok"', false)
            ->assertSee('https://www.tiktok.com/@smpn1ngemplak', false);
    }
}
