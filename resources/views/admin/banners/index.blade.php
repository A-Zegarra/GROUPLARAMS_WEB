@extends('layouts.admin')

@section('title', 'Portadas')

@section('content')
@include('admin.partials.header', ['title' => 'Portadas de página', 'subtitle' => 'La imagen y el texto grande que aparece arriba de cada página.'])
@php
    $pageNames = collect(config('site.pages'))->map(fn ($p) => $p['label'])->all();
    $pageRoutes = collect(config('site.pages'))->map(fn ($p) => $p['route'])->all();
@endphp

<div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
    @forelse($banners as $banner)
        <a href="{{ route('admin.banners.edit', $banner) }}" class="admin-card group overflow-hidden transition hover:-translate-y-0.5 hover:shadow-md">
            <div class="relative h-40 bg-ink">
                @if($banner->image_path)
                    <img src="{{ \App\Support\Site::image($banner->image_path) }}" alt="" class="h-full w-full object-cover opacity-70 transition group-hover:opacity-90">
                @endif
                <div class="absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-ink/90 p-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-accent-400">{{ $pageNames[$banner->page] ?? $banner->page }}</span>
                    <p class="line-clamp-2 font-display font-bold text-white">{{ $banner->title }}</p>
                </div>
                <span class="badge absolute right-3 top-3 {{ $banner->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-200 text-slate-600' }}">{{ $banner->is_active ? 'Activa' : 'Inactiva' }}</span>
            </div>
            <div class="flex items-center justify-between px-4 py-3 text-sm">
                <span class="text-slate-500">{{ $banner->image_path ? 'Con imagen' : 'Sin imagen' }}</span>
                <span class="flex items-center gap-1 font-semibold text-brand-700">Editar <x-icon name="arrow-right" class="h-4 w-4" /></span>
            </div>
        </a>
    @empty
        <p class="text-slate-500">No hay portadas registradas.</p>
    @endforelse
</div>
@endsection
