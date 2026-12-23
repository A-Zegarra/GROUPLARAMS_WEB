@extends('layouts.admin')

@section('title', 'Editar portada')

@section('content')
@php
    $pageNames = collect(config('site.pages'))->map(fn ($p) => $p['label'])->all();
    $pageRoutes = collect(config('site.pages'))->map(fn ($p) => $p['route'])->all();
@endphp
@include('admin.partials.header', ['title' => 'Portada: ' . ($pageNames[$banner->page] ?? $banner->page), 'actions' => (isset($pageRoutes[$banner->page]) ? '<a href="' . route($pageRoutes[$banner->page]) . '" target="_blank" class="admin-btn-light">Ver página</a>' : '') . '<a href="' . route('admin.banners.index') . '" class="admin-btn-light">Volver</a>'])

<form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-[1fr_360px]"
      x-data="{ title: @js(old('title', $banner->title)), subtitle: @js(old('subtitle', $banner->subtitle)), description: @js(old('description', $banner->description)), opacity: {{ old('overlay_opacity', $banner->overlay_opacity ?? 50) }} }">
    @csrf
    @method('PUT')

    <div class="space-y-6">
        {{-- Vista previa en vivo --}}
        <div class="relative overflow-hidden rounded-2xl bg-ink">
            @if($banner->image_path)<img src="{{ \App\Support\Site::image($banner->image_path) }}" alt="" class="absolute inset-0 h-full w-full object-cover">@endif
            <div class="absolute inset-0 bg-ink" :style="'opacity:' + (opacity / 100)"></div>
            <div class="relative p-8 sm:p-10">
                <p class="eyebrow" x-text="subtitle"></p>
                <p class="mt-3 font-display text-3xl font-extrabold leading-tight text-white" x-text="title"></p>
                <p class="mt-3 max-w-lg text-sm text-slate-300" x-text="description"></p>
            </div>
            <span class="absolute right-3 top-3 badge bg-white/90 text-slate-600">Vista previa</span>
        </div>

        <div class="admin-card space-y-5 p-6 sm:p-8">
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="admin-label" for="subtitle">Texto pequeño superior</label>
                    <input id="subtitle" name="subtitle" x-model="subtitle" class="admin-input">
                </div>
                <div>
                    <label class="admin-label" for="title">Título *</label>
                    <input id="title" name="title" x-model="title" required class="admin-input">
                </div>
            </div>
            <div>
                <label class="admin-label" for="description">Descripción</label>
                <textarea id="description" name="description" rows="3" x-model="description" class="admin-input"></textarea>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="admin-label">Botón principal</label>
                    <input name="primary_button_text" value="{{ old('primary_button_text', $banner->primary_button_text) }}" class="admin-input" placeholder="Texto">
                    <input name="primary_button_url" value="{{ old('primary_button_url', $banner->primary_button_url) }}" class="admin-input mt-2" placeholder="Enlace, ej. /servicios">
                </div>
                <div>
                    <label class="admin-label">Botón secundario</label>
                    <input name="secondary_button_text" value="{{ old('secondary_button_text', $banner->secondary_button_text) }}" class="admin-input" placeholder="Texto">
                    <input name="secondary_button_url" value="{{ old('secondary_button_url', $banner->secondary_button_url) }}" class="admin-input mt-2" placeholder="Enlace, ej. /contacto">
                </div>
            </div>
            @if($banner->page !== 'home')<p class="admin-help">Los botones solo se muestran en la portada de Inicio.</p>@endif
        </div>
    </div>

    <div class="space-y-6">
        <div class="admin-card p-6">
            @include('admin.partials.image-field', ['name' => 'image', 'label' => 'Imagen de fondo', 'current' => $banner->image_path, 'removable' => true, 'help' => 'Horizontal, mínimo 1600 px de ancho. Máximo 4 MB.'])
        </div>
        <div class="admin-card space-y-5 p-6">
            <div>
                <label class="admin-label" for="overlay_opacity">Oscurecer imagen: <span x-text="opacity + '%'"></span></label>
                <input id="overlay_opacity" type="range" name="overlay_opacity" min="0" max="90" x-model="opacity" class="w-full accent-brand-700">
                <p class="admin-help">Más oscuro = el texto se lee mejor.</p>
            </div>
            @include('admin.partials.toggle', ['name' => 'is_active', 'label' => 'Portada activa', 'checked' => old('is_active', $banner->is_active)])
        </div>
        <button class="admin-btn-primary w-full"><x-icon name="check" class="h-4 w-4" />Guardar cambios</button>
    </div>
</form>
@endsection
