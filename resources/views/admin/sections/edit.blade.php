@extends('layouts.admin')

@section('title', 'Editar sección')

@section('content')
@php
    $pageNames = collect(config('site.pages'))->map(fn ($p) => $p['label'])->all();
    $pageRoutes = collect(config('site.pages'))->map(fn ($p) => $p['route'])->all();
@endphp
@php
    $hints = [
        'why_us' => 'Escribe un punto por línea con el formato:  Título | Descripción',
        'process' => 'Escribe un paso por línea con el formato:  Título | Descripción',
        'coverage' => 'Escribe los párrafos normalmente. En una línea aparte, escribe las ciudades separadas por |  (ej. Tacna | Arica | Santiago)',
    ];
@endphp
@include('admin.partials.header', ['title' => 'Editar sección', 'subtitle' => 'Página: ' . ($pageNames[$section->page] ?? $section->page), 'actions' => (isset($pageRoutes[$section->page]) ? '<a href="' . route($pageRoutes[$section->page]) . '" target="_blank" class="admin-btn-light">Ver página</a>' : '') . '<a href="' . route('admin.sections.index') . '" class="admin-btn-light">Volver</a>'])

<form action="{{ route('admin.sections.update', $section) }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-[1fr_340px]">
    @csrf
    @method('PUT')

    <div class="admin-card space-y-5 p-6 sm:p-8">
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="admin-label" for="subtitle">Texto pequeño superior</label>
                <input id="subtitle" name="subtitle" value="{{ old('subtitle', $section->subtitle) }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label" for="title">Título</label>
                <input id="title" name="title" value="{{ old('title', $section->title) }}" class="admin-input">
            </div>
        </div>
        <div>
            <label class="admin-label" for="content">Contenido</label>
            @isset($hints[$section->section_key])
                <div class="mb-2 flex items-start gap-2 rounded-xl bg-brand-50 p-3 text-xs text-brand-800"><x-icon name="star" class="mt-0.5 h-4 w-4 shrink-0" />{{ $hints[$section->section_key] }}</div>
            @endisset
            <textarea id="content" name="content" rows="12" class="admin-input font-mono text-[13px] leading-6">{{ old('content', $section->content) }}</textarea>
            <p class="admin-help">Deja una línea en blanco para separar párrafos.</p>
        </div>
    </div>

    <div class="space-y-6">
        <div class="admin-card p-6">
            @include('admin.partials.image-field', ['name' => 'image', 'label' => 'Imagen', 'current' => $section->image_path, 'removable' => true])
        </div>
        <div class="admin-card space-y-5 p-6">
            @include('admin.partials.toggle', ['name' => 'is_active', 'label' => 'Sección visible', 'checked' => old('is_active', $section->is_active)])
            <div>
                <label class="admin-label" for="sort_order">Orden</label>
                <input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $section->sort_order) }}" class="admin-input">
            </div>
        </div>
        <button class="admin-btn-primary w-full"><x-icon name="check" class="h-4 w-4" />Guardar cambios</button>
    </div>
</form>
@endsection
