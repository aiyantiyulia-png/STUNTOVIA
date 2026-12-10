<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NarrativeTemplate;
use Illuminate\Http\Request;

class NarrativeTemplateController extends Controller
{
    public function index()
    {
        $templates = NarrativeTemplate::orderBy('type')
            ->get()
            ->groupBy('type');

        return view('admin.narrative-templates.index', compact('templates'));
    }

    public function create()
    {
        return view('admin.narrative-templates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:normal,stunting,severely_stunted',
            'content' => 'required|string|max:1000',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        NarrativeTemplate::create($validated);

        return redirect()
            ->route('admin.narrative-templates.index')
            ->with('success', 'Template narasi berhasil ditambahkan.');
    }

    public function edit(NarrativeTemplate $narrative_template)
    {
        return view('admin.narrative-templates.edit', [
            'template' => $narrative_template,
        ]);
    }

    public function update(Request $request, NarrativeTemplate $narrative_template)
    {
        $validated = $request->validate([
            'type' => 'required|in:normal,stunting,severely_stunted',
            'content' => 'required|string|max:1000',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $narrative_template->update($validated);

        return redirect()
            ->route('admin.narrative-templates.index')
            ->with('success', 'Template narasi berhasil diperbarui.');
    }

    public function destroy(NarrativeTemplate $narrative_template)
    {
        $narrative_template->delete();

        return redirect()
            ->route('admin.narrative-templates.index')
            ->with('success', 'Template narasi berhasil dihapus.');
    }
}