<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    /**
     * Menampilkan daftar artikel edukasi.
     */
    public function index()
    {
        $educations = Education::latest()->paginate(10);

        return view('admin.educations.index', compact('educations'));
    }

    /**
     * Menampilkan formulir tambah edukasi.
     */
    public function create()
    {
        return view('admin.educations.create');
    }

    /**
     * Menyimpan edukasi baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:20',
            'description' => 'required|string',
            'content' => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Education::create($validated);

        return redirect()
            ->route('admin.educations.index')
            ->with('success', 'Artikel edukasi berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit edukasi.
     */
    public function edit(string $id)
    {
        $education = Education::findOrFail($id);

        return view('admin.educations.edit', compact('education'));
    }

    /**
     * Memperbarui data edukasi.
     */
    public function update(Request $request, string $id)
    {
        $education = Education::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:20',
            'description' => 'required|string',
            'content' => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $education->update($validated);

        return redirect()
            ->route('admin.educations.index')
            ->with('success', 'Artikel edukasi berhasil diperbarui.');
    }

    /**
     * Menghapus artikel edukasi.
     */
    public function destroy(string $id)
    {
        $education = Education::findOrFail($id);
        $education->delete();

        return redirect()
            ->route('admin.educations.index')
            ->with('success', 'Artikel edukasi berhasil dihapus.');
    }
}
