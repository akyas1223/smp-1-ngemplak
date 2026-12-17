<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\SchoolProfile;
use App\Models\Teacher;

class DashboardController extends Controller
{
    public function index()
    {
        $profile = SchoolProfile::first() ?? new SchoolProfile([
            'school_name' => 'SMP Negeri 1 Ngemplak',
            'npsn' => null,
            'accreditation' => null,
            'accreditation_score' => null,
            'principal_name' => null,
        ]);

        $stats = [
            'total_posts' => Post::count(),
            'published_posts' => Post::where('is_published', true)->count(),
            'draft_posts' => Post::where('is_published', false)->count(),
            'total_news' => Post::where('category', 'Berita')->count(),
            'total_announcements' => Post::where('category', 'Pengumuman')->count(),
            'total_teachers' => Teacher::count(),
            'total_galleries' => Gallery::count(),
        ];

        $recentPosts = Post::with('author')
            ->latest()
            ->take(5)
            ->get();

        $recentTeachers = Teacher::latest()
            ->take(4)
            ->get();

        $recentGalleries = Gallery::latest('activity_date')
            ->take(4)
            ->get();

        return view('admin.dashboard', compact('profile', 'stats', 'recentPosts', 'recentTeachers', 'recentGalleries'));
    }
}
