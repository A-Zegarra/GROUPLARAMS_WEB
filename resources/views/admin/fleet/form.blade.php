@extends('layouts.admin')

@section('title', $unit->exists ? 'Editar unidad' : 'Nueva unidad')

@section('content')
@include('admin.partials.header', ['title' => $unit->exists ? 'Editar unidad' : 'Nueva unidad', 'actions' => '<a href="' . route('admin.fleet.index') . '" class="admin-btn-light">Volver</a>'])

<form action="{{ $unit->exists ? route('admin.fleet.update', $unit) : route('admin.fleet.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-[1fr_340px]">
    @csrf
    @if($unit->exists) @method('PUT') @endif

    <div class="admin-card space-y-5 p-6 sm:p-8">
        <div>
            <label class="admin-label" for="name">Nombre *</label>
            <input id="name" name="name" value="{{ old('name', $unit->name) }}" required class="admin-input" placeholder="Ej. Tracto con semirremolque plataforma">
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="admin-label" for="type">Categoría</label>
                <input id="type" name="type" value="{{ old('type', $unit->type) }}" class="admin-input" placeholder="Ej. Carga pesada" list="fleet-types">
                <datalist id="fleet-types"><option value="Carga pesada"><option value="Carga general"><option value="Reparto"><option value="Equipos de apoyo"></datalist>
            </div>
            <div>
                <label class="admin-label" for="capacity">Capacidad</label>
                <input id="capacity" name="capacity" value="{{ old('capacity', $unit->capacity) }}" class="admin-input" placeholder="Ej. Hasta 30 toneladas">
            </div>
        </div>
        <div>
            <label class="admin-label" for="description">Descripción</label>
            <textarea id="description" name="description" rows="4" class="admin-input">{{ old('description', $unit->description) }}</textarea>
        </div>
        @include('admin.partials.icon-picker', ['value' => old('icon', $unit->icon)])
    </div>

    <div class="space-y-6">
        <div class="admin-card p-6">
            @include('admin.partials.image-field', ['name' => 'image', 'label' => 'Foto de la unidad', 'current' => $unit->image_path, 'removable' => true])
        </div>
        <div class="admin-card space-y-5 p-6">
            @include('admin.partials.toggle', ['name' => 'is_active', 'label' => 'Visible en la web', 'checked' => old('is_active', $unit->is_active ?? true)])
            <div>
                <label class="admin-label" for="sort_order">Orden</label>
                <input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $unit->sort_order ?? 0) }}" class="admin-input">
                <p class="admin-help">Los números menores aparecen primero.</p>
            </div>
        </div>
        <button class="admin-btn-primary w-full"><x-icon name="check" class="h-4 w-4" />{{ $unit->exists ? 'Guardar cambios' : 'Agregar unidad' }}</button>
    </div>
</form>
@endsection
