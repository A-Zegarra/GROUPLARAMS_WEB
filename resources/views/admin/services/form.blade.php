@extends('layouts.admin')

@section('title', $service->exists ? 'Editar servicio' : 'Nuevo servicio')

@section('content')
@include('admin.partials.header', ['title' => $service->exists ? 'Editar servicio' : 'Nuevo servicio', 'actions' => '<a href="' . route('admin.services.index') . '" class="admin-btn-light">Volver</a>'])

<form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-[1fr_340px]">
    @csrf
    @if($service->exists) @method('PUT') @endif

    <div class="admin-card space-y-5 p-6 sm:p-8">
        <div class="grid gap-5 sm:grid-cols-[1fr_220px]">
            <div>
                <label class="admin-label" for="title">Título *</label>
                <input id="title" name="title" value="{{ old('title', $service->title) }}" required class="admin-input">
            </div>
            <div>
                <label class="admin-label" for="slug">Dirección web (opcional)</label>
                <input id="slug" name="slug" value="{{ old('slug', $service->slug) }}" class="admin-input" placeholder="se-genera-sola">
            </div>
        </div>
        <div>
            <label class="admin-label" for="short_description">Descripción corta</label>
            <textarea id="short_description" name="short_description" rows="2" maxlength="500" class="admin-input">{{ old('short_description', $service->short_description) }}</textarea>
            <p class="admin-help">Aparece en las tarjetas del inicio. Máximo 500 caracteres.</p>
        </div>
        <div>
            <label class="admin-label" for="description">Descripción completa</label>
            <textarea id="description" name="description" rows="8" class="admin-input">{{ old('description', $service->description) }}</textarea>
            <p class="admin-help">Deja una línea en blanco para separar párrafos.</p>
        </div>
        @include('admin.partials.icon-picker', ['value' => old('icon', $service->icon)])
    </div>

    <div class="space-y-6">
        <div class="admin-card p-6">
            @include('admin.partials.image-field', ['name' => 'image', 'label' => 'Imagen del servicio', 'current' => $service->image_path, 'removable' => true])
        </div>
        <div class="admin-card space-y-5 p-6">
            @include('admin.partials.toggle', ['name' => 'is_active', 'label' => 'Visible en la web', 'checked' => old('is_active', $service->exists ? $service->is_active : true)])
            @include('admin.partials.toggle', ['name' => 'is_featured', 'label' => 'Destacado', 'help' => 'Aparece primero en el inicio.', 'checked' => old('is_featured', $service->is_featured)])
            <div>
                <label class="admin-label" for="sort_order">Orden</label>
                <input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" class="admin-input">
            </div>
        </div>
        <button class="admin-btn-primary w-full"><x-icon name="check" class="h-4 w-4" />{{ $service->exists ? 'Guardar cambios' : 'Crear servicio' }}</button>
    </div>
</form>
@endsection
