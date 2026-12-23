@extends('layouts.public')

@php
    use App\Support\Site;
    $images = $gallery->map(fn ($p) => Site::image($p));
@endphp

@section('title', $banner->title ?? 'Nuestra flota')

@section('content')
@include('partials.page-hero', ['title' => 'Nuestra flota', 'eyebrow' => 'Flota', 'text' => 'Unidades preparadas para carga pesada, carga general y reparto.', 'fallbackImage' => $images[0] ?? null, 'crumb' => 'Flota'])

<section class="py-16 sm:py-24">
    <div class="container-x">
        @if($fleet->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($fleet as $i => $unit)
                    @include('public.partials.fleet-card', ['unit' => $unit, 'i' => $i])
                @endforeach
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-3">
                @foreach([['crane', 'Carga pesada', 'Semirremolques y plataformas para maquinaria, estructuras y cargas sobredimensionadas.'], ['truck', 'Carga general', 'Unidades para mercadería paletizada, insumos industriales y carga consolidada.'], ['box', 'Reparto local', 'Vehículos ágiles para distribución urbana y entregas de última milla.']] as $i => [$icon, $title, $text])
                    <div class="reveal card p-8" style="--delay: {{ $i * 100 }}ms">
                        <span class="grid h-14 w-14 place-items-center rounded-2xl bg-accent-500 text-white shadow-glow"><x-icon :name="$icon" class="h-7 w-7" /></span>
                        <h2 class="mt-6 font-display text-xl font-bold">{{ $title }}</h2>
                        <p class="mt-3 text-sm leading-7 text-slate-500">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

@if($images->count())
<section class="bg-slate-50 py-16 sm:py-24" x-data="lightbox(@js($images->values()))">
    <div class="container-x">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow reveal justify-center">En ruta</p>
            <h2 class="section-title reveal mt-4">{{ $site['fleet_gallery_title'] }}</h2>
        </div>
        <div class="mt-12 grid grid-cols-2 gap-4 md:grid-cols-4">
            @foreach($images->take(8) as $i => $img)
                <button type="button" @click="show({{ $i }})" class="reveal group relative overflow-hidden rounded-3xl {{ $i === 0 ? 'col-span-2 row-span-2' : '' }}" style="--delay: {{ ($i % 4) * 60 }}ms">
                    <img src="{{ $img }}" alt="Unidad en operación {{ $i + 1 }}" class="aspect-square h-full w-full object-cover transition duration-700 group-hover:scale-110" loading="lazy" decoding="async">
                </button>
            @endforeach
        </div>
    </div>
    @include('public.partials.lightbox')
</section>
@endif

@include('partials.cta')
@endsection
