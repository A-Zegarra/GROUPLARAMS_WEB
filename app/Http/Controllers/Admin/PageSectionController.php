<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageSectionController extends Controller
{
    public function index()
    {
        $sections = PageSection::orderBy('page')
            ->orderBy('sort_order')
            ->orderBy('section_key')
            ->get();

        return view('admin.sections.index', compact('sections'));
    }

    public function edit(PageSection $section)
    {
        return view('admin.sections.edit', compact('section'));
    }

    public function update(Request $request, PageSection $section)
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data = [
            'title' => $validated['title'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'content' => $validated['content'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];

        \App\Support\ImageUpload::apply($request, $section, 'sections', $data);

        $section->update($data);

        return redirect()
            ->route('admin.sections.index')
            ->with('success', 'Sección actualizada correctamente.');
    }
}