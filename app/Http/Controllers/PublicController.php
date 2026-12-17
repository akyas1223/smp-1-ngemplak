<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\SchoolFacility;
use App\Models\SchoolActivity;
use App\Models\SchoolProfile;
use App\Models\Teacher;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Shared helper to retrieve school profile
     */
    protected function getProfile(): SchoolProfile
    {
        return SchoolProfile::first() ?? new SchoolProfile([
            'school_name' => 'SMP Negeri 1 Ngemplak',
            'npsn' => 'Belum diisi',
            'accreditation' => 'A',
            'status' => 'Negeri',
            'principal_name' => 'Drs. H. Bambang Sutrisno, M.Pd.',
            'address' => 'Kecamatan Ngemplak, Kabupaten Boyolali, Jawa Tengah',
            'student_count' => 864,
            'teacher_count' => 54,
            'class_count' => 24,
            'accreditation_score' => 96,
        ]);
    }

    /**
     * Beranda (Homepage)
     */
    public function home()
    {
        $profile = $this->getProfile();

        $latestPosts = Post::where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        $featuredTeachers = Teacher::where('is_active', true)
            ->orderBy('order')
            ->take(4)
            ->get();

        $featuredGalleries = Gallery::latest('activity_date')
            ->take(4)
            ->get();

        return view('public.home', compact('profile', 'latestPosts', 'featuredTeachers', 'featuredGalleries'));
    }

    /**
     * Profil Sekolah (Visi Misi, Sejarah, Identitas, Fasilitas)
     */
    public function profile()
    {
        $profile = $this->getProfile();
        $facilities = SchoolFacility::orderBy('sort_order')->orderBy('name')->get();

        return view('public.profile', compact('profile', 'facilities'));
    }

    /**
     * Direktori Guru & Tenaga Kependidikan
     */
    public function teachers(Request $request)
    {
        $profile = $this->getProfile();
        $query = Teacher::where('is_active', true);

        // Filter by category/type
        if ($request->filled('type') && $request->type !== 'Semua') {
            $query->where('type', $request->type);
        }

        // Search by name or subject
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('position', 'like', "%{$q}%")
                    ->orWhere('nip', 'like', "%{$q}%");
            });
        }

        $teachers = $query->orderBy('order')->orderBy('name')->paginate(12)->withQueryString();
        $activeType = $request->get('type', 'Semua');

        return view('public.teachers', compact('profile', 'teachers', 'activeType'));
    }

    /**
     * Berita & Pengumuman (Daftar Artikel)
     */
    public function posts(Request $request)
    {
        $profile = $this->getProfile();
        $query = Post::where('is_published', true);

        // Filter by category
        if ($request->filled('kategori') && in_array($request->kategori, ['Berita', 'Pengumuman'])) {
            $query->where('category', $request->kategori);
        }

        // Search by title or excerpt
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('excerpt', 'like', "%{$q}%")
                    ->orWhere('content', 'like', "%{$q}%");
            });
        }

        $posts = $query->latest('published_at')->paginate(9)->withQueryString();
        $activeCategory = $request->get('kategori', 'Semua');

        return view('public.posts', compact('profile', 'posts', 'activeCategory'));
    }

    /**
     * Detail Berita / Pengumuman
     */
    public function postDetail($slug)
    {
        $profile = $this->getProfile();

        $post = Post::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // Recent related posts
        $relatedPosts = Post::where('is_published', true)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('public.post-detail', compact('profile', 'post', 'relatedPosts'));
    }

    /**
     * Galeri Dokumentasi Kegiatan
     */
    public function galleries()
    {
        $profile = $this->getProfile();
        $galleries = Gallery::latest('activity_date')->paginate(12);

        return view('public.galleries', compact('profile', 'galleries'));
    }

    public function achievements()
    {
        return $this->activityPage('Prestasi');
    }

    public function extracurriculars()
    {
        return $this->activityPage('Ekstrakurikuler');
    }

    private function activityPage(string $type)
    {
        $profile = $this->getProfile();
        $activities = SchoolActivity::where('type', $type)
            ->latest('activity_date')
            ->paginate(12);
        $title = $type === 'Prestasi' ? 'Prestasi Sekolah' : 'Ekstrakurikuler';

        return view('public.activities', compact('profile', 'activities', 'title', 'type'));
    }

    /**
     * Kontak Sekolah
     */
    public function contact()
    {
        $profile = $this->getProfile();

        return view('public.contact', compact('profile'));
    }

    /**
     * Store a message submitted through the public contact form.
     */
    public function storeContactMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'contact' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'contact.required' => 'Alamat email atau nomor telepon wajib diisi.',
            'message.required' => 'Isi pesan wajib diisi.',
            'message.max' => 'Isi pesan tidak boleh melebihi 5.000 karakter.',
        ]);

        ContactMessage::create($validated);

        return redirect()->route('contact')
            ->with('success', 'Pesan Anda berhasil dikirim. Pihak sekolah akan menindaklanjutinya.');
    }
}
