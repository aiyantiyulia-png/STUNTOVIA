<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Services\MphCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChildController extends Controller
{
    // DATA ANAK
    public function index(MphCalculator $mphCalculator)
    {
        $children = Child::where('user_id', Auth::id())
            ->latest()
            ->get();

        foreach ($children as $child) {
            if ($child->father_height !== null && $child->mother_height !== null) {
                $child->mph_result = $mphCalculator->calculate($child);
            } else {
                $child->mph_result = null;
            }
        }

        return view('user.anak.index', compact('children'));
    }

    public function create()
    {
        return view('user.anak.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date|before_or_equal:today',
            'gender' => 'required|in:L,P',
            'parent_name' => 'required|string|max:255',
            'address' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();

        Child::create($validated);

        return redirect()
            ->route('user.anak')
            ->with('success', 'Data anak berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $child = Child::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('user.anak.edit', compact('child'));
    }

    public function update(Request $request, $id)
    {
        $child = Child::where('user_id', Auth::id())
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date|before_or_equal:today',
            'gender' => 'required|in:L,P',
            'parent_name' => 'required|string|max:255',
            'address' => 'nullable|string',
        ]);

        $child->update($validated);

        return redirect()
            ->route('user.anak')
            ->with('success', 'Data anak berhasil diperbarui!');
    }

    // FORM KALKULATOR MPH
    public function mphForm()
    {
        $children = Child::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.mph-form', compact('children'));
    }

    // PROSES PERHITUNGAN MPH
    public function calculateMph(Request $request, MphCalculator $mphCalculator)
    {
        $validated = $request->validate([
            'child_id' => 'required|integer',
            'father_height' => 'required|numeric|between:100,250',
            'mother_height' => 'required|numeric|between:100,250',
        ]);

        $child = Child::where('user_id', Auth::id())
            ->findOrFail($validated['child_id']);

        $child->update([
            'father_height' => $validated['father_height'],
            'mother_height' => $validated['mother_height'],
        ]);

        return redirect()
            ->route('user.mph')
            ->with('success', 'Estimasi tinggi badan berhasil dihitung!');
    }

    // HALAMAN HASIL MPH
    public function mph(MphCalculator $mphCalculator)
    {
        $children = Child::where('user_id', Auth::id())
            ->latest()
            ->get();

        foreach ($children as $child) {
            if ($child->father_height !== null && $child->mother_height !== null) {
                $child->mph_result = $mphCalculator->calculate($child);
            } else {
                $child->mph_result = null;
            }
        }

        return view('user.estimasi-tinggi', compact('children'));
    }

    // HAPUS DATA ANAK
    public function destroy($id)
    {
        $child = Child::where('user_id', Auth::id())
            ->findOrFail($id);

        $child->delete();

        return redirect()
            ->route('user.anak')
            ->with('success', 'Data anak berhasil dihapus!');
    }
}
