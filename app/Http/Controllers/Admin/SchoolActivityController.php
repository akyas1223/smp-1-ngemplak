<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SchoolActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = SchoolActivity::query();

        if ($request->filled('type') && in_array($request->type, ['Prestasi', 'Ekstrakurikuler'], true)) {
            $query->where('type', $request->type);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $activities = $query->latest('activity_date')->paginate(12)->withQueryString();

        return view('admin.activities.index', compact('activities'));
    }

    public function create()
    {
        return view('admin.activities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:Prestasi,Ekstrakurikuler'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'activity_date' => ['nullable', 'date'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('activities', 'public');
        }

        SchoolActivity::create($validated);

        return redirect()->route('admin.activities.index')
            ->with('success', 'Data kegiatan sekolah berhasil ditambahkan.');
    }

    public function edit(SchoolActivity $activity)
    {
        return view('admin.activities.edit', compact('activity'));
    }

    public function update(Request $request, SchoolActivity $activity)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:Prestasi,Ekstrakurikuler'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'activity_date' => ['nullable', 'date'],
        ]);

        if ($request->hasFile('image')) {
            if ($activity->image && Storage::disk('public')->exists($activity->image)) {
                Storage::disk('public')->delete($activity->image);
            }

            $validated['image'] = $request->file('image')->store('activities', 'public');
        }

        $activity->update($validated);

        return redirect()->route('admin.activities.index')
            ->with('success', 'Data kegiatan sekolah berhasil diperbarui.');
    }

    public function destroy(SchoolActivity $activity)
    {
        if ($activity->image && Storage::disk('public')->exists($activity->image)) {
            Storage::disk('public')->delete($activity->image);
        }

        $activity->delete();

        return redirect()->route('admin.activities.index')
            ->with('success', 'Data kegiatan sekolah berhasil dihapus.');
    }
}
