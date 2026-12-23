@extends('layouts.admin')

@section('title', 'Flota')

@section('content')
@include('admin.partials.header', ['title' => 'Flota', 'subtitle' => 'Unidades que se muestran en la página Flota y en el inicio.', 'actions' => '<a href="' . route('admin.fleet.create') . '" class="admin-btn-accent">+ Agregar unidad</a>'])

<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
    @forelse($units as $unit)
        <div class="admin-card group overflow-hidden">
            <div class="relative h-44 bg-gradient-to-br from-brand-700 to-brand-950">
                @if($unit->image_path)
                    <img src="{{ \App\Support\Site::image($unit->image_path) }}" alt="" class="h-full w-full object-cover">
                @else
                    <div class="grid h-full place-items-center text-white/30"><x-icon :name="$unit->icon ?: 'truck'" class="h-16 w-16" /></div>
                @endif
                <span class="badge absolute left-3 top-3 {{ $unit->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-200 text-slate-600' }}">{{ $unit->is_active ? 'Visible' : 'Oculto' }}</span>
                <span class="badge absolute right-3 top-3 bg-white/90 text-slate-600">Orden {{ $unit->sort_order }}</span>
            </div>
            <div class="p-5">
                <p class="text-xs font-semibold uppercase text-accent-600">{{ $unit->type ?: 'Sin categoría' }}</p>
                <h2 class="mt-1 font-display text-lg font-bold text-ink">{{ $unit->name }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $unit->capacity }}</p>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('admin.fleet.edit', $unit) }}" class="admin-btn-light flex-1"><x-icon name="edit" class="h-4 w-4" />Editar</a>
                    <form action="{{ route('admin.fleet.destroy', $unit) }}" method="POST" onsubmit="return confirm('¿Eliminar esta unidad?')">
                        @csrf @method('DELETE')
                        <button class="admin-btn-danger" aria-label="Eliminar"><x-icon name="trash" class="h-4 w-4" /></button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="admin-card col-span-full p-12 text-center">
            <x-icon name="truck" class="mx-auto h-12 w-12 text-slate-300" />
            <p class="mt-3 font-semibold text-ink">Aún no registras unidades</p>
            <p class="text-sm text-slate-500">Mientras tanto la web muestra 3 categorías generales.</p>
            <a href="{{ route('admin.fleet.create') }}" class="admin-btn-accent mt-5">Agregar la primera unidad</a>
        </div>
    @endforelse
</div>
@endsection
