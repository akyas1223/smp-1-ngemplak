<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolFacility;
use Illuminate\Http\Request;

class SchoolFacilityController extends Controller
{
    public function index()
    {
        $facilities = SchoolFacility::orderBy('sort_order')
            ->orderBy('name')
            ->paginate(12);

        return view('admin.facilities.index', compact('facilities'));
    }

    public function create()
    {
        return view('admin.facilities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order']
            ?? ((int) SchoolFacility::max('sort_order') + 1);

        SchoolFacility::create($validated);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas sekolah berhasil ditambahkan.');
    }

    public function edit(SchoolFacility $facility)
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(Request $request, SchoolFacility $facility)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($validated['sort_order'] === null) {
            unset($validated['sort_order']);
        }

        $facility->update($validated);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas sekolah berhasil diperbarui.');
    }

    public function destroy(SchoolFacility $facility)
    {
        $facility->delete();

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas sekolah berhasil dihapus.');
    }
}
