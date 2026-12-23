@extends('layouts.admin')

@section('title', 'Galería')

@section('content')
@include('admin.partials.header', ['title' => 'Galería de fotos', 'subtitle' => 'Fotos de la portada de Inicio, la franja de fotos y las galerías de Conócenos y Flota.'])

{{-- Subir varias fotos --}}
<form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="admin-card mb-6 p-6"
      x-data="{ files: [], pick(e) { this.files = [...e.target.files].map(f => ({ name: f.name, url: URL.createObjectURL(f) })) } }">
    @csrf
    <label class="flex cursor-pointer flex-col items-center justify-center gap-3 rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-8 text-center transition hover:border-brand-400 hover:bg-brand-50"
           @dragover.prevent @drop.prevent="$refs.input.files = $event.dataTransfer.files; pick({ target: $refs.input })">
        <span class="grid h-14 w-14 place-items-center rounded-2xl bg-brand-700 text-white"><x-icon name="image" class="h-7 w-7" /></span>
        <span class="font-semibold text-ink">Haz clic o arrastra aquí tus fotos</span>
        <span class="text-sm text-slate-500">Puedes elegir hasta 20 a la vez · JPG, PNG o WEBP · máximo 4 MB cada una</span>
        <input x-ref="input" type="file" name="images[]" accept="image/*" multiple class="sr-only" @change="pick($event)">
    </label>
    <div x-show="files.length" x-cloak class="mt-4">
        <div class="grid grid-cols-3 gap-2 sm:grid-cols-6 lg:grid-cols-10">
            <template x-for="file in files" :key="file.url">
                <img :src="file.url" :alt="file.name" class="aspect-square w-full rounded-xl object-cover">
            </template>
        </div>
        <div class="mt-4 flex items-center justify-between">
            <p class="text-sm text-slate-500"><span x-text="files.length"></span> foto(s) seleccionada(s)</p>
            <button class="admin-btn-accent"><x-icon name="plus" class="h-4 w-4" />Subir fotos</button>
        </div>
    </div>
</form>

@if($images->isEmpty())
    <div class="admin-card p-10 text-center">
        <x-icon name="image" class="mx-auto h-12 w-12 text-slate-300" />
        <p class="mt-3 font-semibold text-ink">La galería está vacía</p>
        <p class="text-sm text-slate-500">Mientras tanto, la web usa las fotos de servicios, secciones y portadas.</p>
        <form action="{{ route('admin.gallery.import') }}" method="POST" class="mt-5">
            @csrf
            <button class="admin-btn-light"><x-icon name="layers" class="h-4 w-4" />Importar las fotos que ya tiene la web</button>
        </form>
    </div>
@else
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-500">
        <p>{{ $images->count() }} fotos · <span class="font-semibold text-accent-600">{{ $images->where('show_in_hero', true)->count() }}</span> en la portada de Inicio</p>
        <form action="{{ route('admin.gallery.import') }}" method="POST">@csrf<button class="font-semibold text-brand-700 hover:underline">Importar fotos del sitio</button></form>
    </div>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach($images as $image)
            <div class="admin-card overflow-hidden {{ $image->is_active ? '' : 'opacity-60' }}">
                <div class="relative">
                    <img src="{{ \App\Support\Site::image($image->image_path) }}" alt="" class="aspect-[4/3] w-full object-cover" loading="lazy" decoding="async">
                    <div class="absolute left-2 top-2 flex gap-1">
                        @if($image->show_in_hero)<span class="badge bg-accent-500 text-white">Portada</span>@endif
                        @unless($image->is_active)<span class="badge bg-slate-700 text-white">Oculta</span>@endunless
                    </div>
                    <form action="{{ route('admin.gallery.destroy', $image) }}" method="POST" onsubmit="return confirm('¿Eliminar esta foto? Esta acción no se puede deshacer.')" class="absolute right-2 top-2">
                        @csrf @method('DELETE')
                        <button class="grid h-9 w-9 place-items-center rounded-full bg-white/90 text-red-600 shadow hover:bg-white" aria-label="Eliminar foto"><x-icon name="trash" class="h-4 w-4" /></button>
                    </form>
                </div>
                <form action="{{ route('admin.gallery.update', $image) }}" method="POST" class="space-y-3 p-4">
                    @csrf @method('PUT')
                    <input name="caption" value="{{ $image->caption }}" placeholder="Descripción (opcional)" class="admin-input !py-2">
                    <div class="flex items-center gap-3">
                        <label class="flex items-center gap-2 text-xs text-slate-500">Orden <input type="number" min="0" name="sort_order" value="{{ $image->sort_order }}" class="admin-input w-20 !py-1.5"></label>
                    </div>
                    <div class="space-y-2 text-sm">
                        <label class="flex items-center gap-2"><input type="checkbox" name="show_in_hero" value="1" @checked($image->show_in_hero) class="rounded border-slate-300 text-accent-500 focus:ring-accent-200"> Mostrar en la portada de Inicio</label>
                        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked($image->is_active) class="rounded border-slate-300 text-brand-700 focus:ring-brand-200"> Visible en la web</label>
                    </div>
                    <button class="admin-btn-light w-full !py-2">Guardar</button>
                </form>
            </div>
        @endforeach
    </div>
@endif
@endsection
