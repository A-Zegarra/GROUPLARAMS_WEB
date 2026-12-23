@extends('layouts.admin')

@section('title', 'Secciones')

@section('content')
@include('admin.partials.header', ['title' => 'Secciones de contenido', 'subtitle' => 'Bloques de texto e imagen dentro de cada página.'])
@php
    $pageNames = collect(config('site.pages'))->map(fn ($p) => $p['label'])->all();
    $pageRoutes = collect(config('site.pages'))->map(fn ($p) => $p['route'])->all();
@endphp

@php
    $sectionNames = ['intro' => 'Presentación de la empresa', 'intro_image_2' => 'Imagen secundaria', 'why_us' => '¿Por qué elegirnos?', 'process' => 'Así trabajamos (pasos)', 'cta' => 'Llamado a cotizar', 'coverage' => 'Cobertura y rutas', 'company' => 'Quiénes somos', 'main_image' => 'Imagen principal'];
@endphp

<div class="space-y-8">
    @foreach($sections->groupBy('page') as $page => $items)
        <div>
            <h2 class="mb-3 flex items-center gap-2 text-sm font-bold uppercase tracking-wider text-slate-500"><x-icon name="layout" class="h-4 w-4" />{{ $pageNames[$page] ?? $page }}</h2>
            <div class="admin-card divide-y divide-slate-100">
                @foreach($items as $section)
                    <a href="{{ route('admin.sections.edit', $section) }}" class="flex items-center gap-4 p-4 transition hover:bg-slate-50 sm:px-6">
                        <div class="h-12 w-16 shrink-0 overflow-hidden rounded-lg bg-slate-100">
                            @if($section->image_path)<img src="{{ \App\Support\Site::image($section->image_path) }}" alt="" class="h-full w-full object-cover">@else<div class="grid h-full place-items-center text-slate-300"><x-icon name="layers" /></div>@endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-ink">{{ $sectionNames[$section->section_key] ?? $section->section_key }}</p>
                            <p class="truncate text-sm text-slate-500">{{ $section->title ?: 'Sin título' }}</p>
                        </div>
                        <span class="badge {{ $section->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">{{ $section->is_active ? 'Visible' : 'Oculta' }}</span>
                        <x-icon name="chevron-right" class="h-5 w-5 text-slate-400" />
                    </a>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endsection
