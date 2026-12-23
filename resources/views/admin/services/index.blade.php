@extends('layouts.admin')

@section('title', 'Servicios')

@section('content')
@include('admin.partials.header', ['title' => 'Servicios', 'subtitle' => 'Se muestran en Inicio, en la página Servicios y en el pie de página.', 'actions' => '<a href="' . route('admin.services.create') . '" class="admin-btn-accent">+ Nuevo servicio</a>'])

<div class="admin-card overflow-hidden">
    <ul class="divide-y divide-slate-100">
        @forelse($services as $service)
            <li class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:px-6">
                <div class="flex min-w-0 flex-1 items-center gap-4">
                    <div class="relative h-16 w-24 shrink-0 overflow-hidden rounded-xl bg-brand-50">
                        @if($service->image_path)
                            <img src="{{ \App\Support\Site::image($service->image_path) }}" alt="" class="h-full w-full object-cover">
                        @else
                            <div class="grid h-full place-items-center text-brand-300"><x-icon :name="$service->icon ?: 'truck'" class="h-7 w-7" /></div>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <p class="flex items-center gap-2 font-semibold text-ink"><x-icon :name="$service->icon ?: 'truck'" class="h-4 w-4 text-accent-500" />{{ $service->title }}</p>
                        <p class="truncate text-sm text-slate-500">{{ $service->short_description }}</p>
                        <div class="mt-1 flex flex-wrap gap-1.5">
                            <span class="badge {{ $service->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">{{ $service->is_active ? 'Visible' : 'Oculto' }}</span>
                            @if($service->is_featured)<span class="badge bg-accent-100 text-accent-700">Destacado</span>@endif
                            <span class="badge bg-slate-100 text-slate-500">Orden {{ $service->sort_order }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('services.show', $service) }}" target="_blank" class="admin-btn-light" title="Ver en la web"><x-icon name="external" class="h-4 w-4" /></a>
                    <a href="{{ route('admin.services.edit', $service) }}" class="admin-btn-light"><x-icon name="edit" class="h-4 w-4" />Editar</a>
                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('¿Eliminar este servicio?')">
                        @csrf @method('DELETE')
                        <button class="admin-btn-danger" aria-label="Eliminar"><x-icon name="trash" class="h-4 w-4" /></button>
                    </form>
                </div>
            </li>
        @empty
            <li class="p-12 text-center text-slate-400">Aún no hay servicios.</li>
        @endforelse
    </ul>
</div>
@endsection
