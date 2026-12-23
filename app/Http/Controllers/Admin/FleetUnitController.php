<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FleetUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FleetUnitController extends Controller
{
    public function index()
    {
        $units = FleetUnit::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.fleet.index', compact('units'));
    }

    public function create()
    {
        return view('admin.fleet.form', ['unit' => new FleetUnit(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('fleet', 'public');
        }

        FleetUnit::create($data);

        return redirect()->route('admin.fleet.index')->with('success', 'Unidad agregada a la flota.');
    }

    public function edit(FleetUnit $fleet)
    {
        return view('admin.fleet.form', ['unit' => $fleet]);
    }

    public function update(Request $request, FleetUnit $fleet)
    {
        $data = $this->validated($request);

        \App\Support\ImageUpload::apply($request, $fleet, 'fleet', $data);

        $fleet->update($data);

        return redirect()->route('admin.fleet.index')->with('success', 'Unidad actualizada correctamente.');
    }

    public function destroy(FleetUnit $fleet)
    {
        if ($fleet->image_path) {
            Storage::disk('public')->delete($fleet->image_path);
        }

        $fleet->delete();

        return redirect()->route('admin.fleet.index')->with('success', 'Unidad eliminada.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:255'],
            'capacity' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'icon' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [], ['name' => 'nombre', 'image' => 'imagen']);

        unset($validated['image']);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
