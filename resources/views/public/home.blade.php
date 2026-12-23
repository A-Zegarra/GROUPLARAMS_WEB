@extends('layouts.public')

@php
    use App\Support\Site;

    $intro = $sections['intro'] ?? null;
    $whyUs = $sections['why_us'] ?? null;
    $process = $sections['process'] ?? null;
    $coverage = $sections['coverage'] ?? null;
    $cta = $sections['cta'] ?? null;

    // Portada: imagen del banner + fotos marcadas "en portada" (o las primeras de la galería).
    $heroImages = collect([$banner->image_path ?? null])
        ->merge($heroImages->isNotEmpty() ? $heroImages : $gallery->take(3))
        ->filter()->unique()->take(6)
        ->map(fn ($p) => Site::image($p))->values();
    $stats = Site::stats();

    $whyItems = Site::pairs($whyUs->content ?? '') ?: [
        ['title' => 'Unidades para carga pesada', 'text' => 'Equipos preparados para cargas sobredimensionadas, maquinaria e insumos industriales.'],
        ['title' => 'Corredor Perú – Chile', 'text' => 'Experiencia en operaciones de transporte terrestre internacional y su documentación.'],
        ['title' => 'Seguimiento constante', 'text' => 'Te mantenemos informado del estado de tu carga en cada etapa del viaje.'],
        ['title' => 'Atención personalizada', 'text' => 'Un equipo que planifica contigo cada servicio según tus requerimientos.'],
    ];
    $whyIcons = ['crane', 'globe', 'route', 'users', 'shield', 'clock'];

    $steps = Site::pairs($process->content ?? '') ?: [
        ['title' => 'Cotiza', 'text' => 'Cuéntanos qué necesitas transportar, el origen y el destino.'],
        ['title' => 'Planificamos', 'text' => 'Definimos la unidad, la ruta, los tiempos y la documentación.'],
        ['title' => 'Transportamos', 'text' => 'Cargamos y movemos tu mercadería con seguimiento en ruta.'],
        ['title' => 'Entregamos', 'text' => 'Tu carga llega a destino y cerramos el servicio contigo.'],
    ];
    $stepIcons = ['calculator', 'route', 'truck', 'check-circle'];

    $cities = Site::chips($coverage->content ?? '') ?: ['Perú', 'Chile', 'Bolivia', 'Argentina'];
    $introParagraphs = Site::paragraphs($intro->content ?? '') ?: ['Movemos la carga de tu empresa por carretera, dentro del Perú y hacia Chile, con unidades preparadas para carga pesada, personal capacitado y seguimiento en cada etapa del viaje.'];
    $introImage = Site::image($intro->image_path ?? null) ?? ($heroImages[1] ?? $heroImages[0] ?? null);
    $introImage2 = Site::image(($sections['intro_image_2'] ?? null)?->image_path) ?? ($heroImages[2] ?? null);
@endphp

@section('description', $banner->description ?? $site['company_summary'])

@section('content')

{{-- ============ HERO ============ --}}
<section class="relative isolate overflow-hidden bg-ink" x-data="slider({{ max($heroImages->count(), 1) }}, 6500)" @touchstart.passive="touchStart($event)" @touchend.passive="touchEnd($event)">
    {{-- Fotos: en celular y tablet se ven completas en una franja superior; en computadora cubren todo el fondo. --}}
    <div class="absolute inset-x-0 top-0 -z-20 h-[min(68vw,26rem)] lg:inset-0 lg:h-auto">
        @foreach($heroImages as $i => $image)
            <div class="absolute inset-0 transition-opacity duration-[1500ms]" :class="current === {{ $i }} ? 'opacity-100' : 'opacity-0'">
                <img src="{{ $image }}" alt="" class="h-full w-full object-cover lg:animate-kenburns" @if($i > 0) loading="lazy" decoding="async" @else fetchpriority="high" @endif>
            </div>
        @endforeach
        <div class="absolute inset-0 bg-gradient-to-b from-ink/10 via-ink/35 to-ink lg:hidden"></div>
    </div>
    <div class="absolute inset-0 -z-10 hidden bg-gradient-to-r from-ink via-ink/85 to-ink/30 lg:block"></div>
    <div class="absolute inset-0 -z-10 hidden bg-gradient-to-t from-ink via-transparent to-transparent lg:block"></div>
    <div class="absolute inset-0 -z-10 bg-grid opacity-30"></div>

    <div class="container-x grid items-center gap-10 pb-12 pt-[min(50vw,19rem)] lg:min-h-[calc(100svh-7.5rem)] lg:grid-cols-[1.25fr_1fr] lg:gap-12 lg:py-20">
        <div>
            <p class="eyebrow reveal">{{ $banner->subtitle ?? 'Logística y transporte' }}</p>
            <h1 class="reveal mt-4 font-display text-[2.15rem] font-extrabold leading-[1.08] text-white sm:mt-5 sm:text-5xl lg:text-7xl" style="--delay: 80ms">
                {{ $banner->title ?? 'Transporte de carga pesada' }}
            </h1>
            <p class="reveal mt-4 line-clamp-4 max-w-xl text-base leading-7 text-slate-300 sm:mt-6 sm:line-clamp-none sm:text-lg sm:leading-8" style="--delay: 160ms">
                {{ $banner->description ?? $site['company_summary'] }}
            </p>
            <div class="reveal mt-7 grid grid-cols-2 gap-3 sm:mt-9 sm:flex sm:flex-wrap" style="--delay: 240ms">
                <a href="{{ $banner->primary_button_url ?? route('services') }}" class="btn-accent !px-4 !py-3 text-[13px] sm:!px-6 sm:!py-3.5 sm:text-sm">
                    <span class="whitespace-nowrap">{{ $banner->primary_button_text ?? 'Explorar servicios' }}</span> <x-icon name="arrow-right" class="hidden h-4 w-4 min-[400px]:block" />
                </a>
                <a href="{{ $banner->secondary_button_url ?? route('contact') }}" class="btn-ghost !px-4 !py-3 text-[13px] sm:!px-6 sm:!py-3.5 sm:text-sm">
                    <span class="whitespace-nowrap">{{ $banner->secondary_button_text ?? 'Contáctanos' }}</span>
                </a>
            </div>

            <div class="reveal mt-7 flex flex-wrap items-center gap-x-5 gap-y-2.5 text-xs font-semibold text-slate-300 sm:mt-12 sm:gap-x-8 sm:gap-y-3 sm:text-sm" style="--delay: 320ms">
                @foreach(Site::lines($site['hero_badges']) as $badge)
                    <span class="flex items-center gap-1.5 sm:gap-2"><x-icon name="check-circle" class="h-4 w-4 text-accent-500 sm:h-5 sm:w-5" />{{ $badge }}</span>
                @endforeach
            </div>

            @if($heroImages->count() > 1)
                <div class="mt-7 flex gap-2 sm:mt-10">
                    @foreach($heroImages as $i => $image)
                        <button type="button" @click="go({{ $i }})" class="h-1.5 rounded-full transition-all duration-500" :class="current === {{ $i }} ? 'w-10 bg-accent-500' : 'w-4 bg-white/30 hover:bg-white/60'" aria-label="Imagen {{ $i + 1 }}"></button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Cotización rápida --}}
        <form action="{{ route('quote') }}" method="GET" class="reveal rounded-3xl border border-white/10 bg-white/10 p-6 shadow-2xl backdrop-blur-xl sm:p-8" style="--delay: 200ms">
            <div class="flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-accent-500 text-white"><x-icon name="calculator" /></span>
                <div>
                    <h2 class="font-display text-xl font-bold text-white">{{ $site['quick_quote_title'] }}</h2>
                    <p class="text-sm text-slate-300">{{ $site['quick_quote_text'] }}</p>
                </div>
            </div>
            <div class="mt-6 space-y-4">
                <div>
                    <label for="q-service" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-300">Tipo de servicio</label>
                    <select id="q-service" name="service" class="block w-full rounded-xl border-white/10 bg-white/90 px-4 py-3 text-sm text-ink focus:border-accent-500 focus:ring-4 focus:ring-accent-500/30">
                        @foreach(config('site.quote_services') as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="q-origin" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-300">Origen</label>
                        <input id="q-origin" name="origin" type="text" placeholder="Ej. Tacna" class="block w-full rounded-xl border-white/10 bg-white/90 px-4 py-3 text-sm text-ink placeholder:text-slate-400 focus:border-accent-500 focus:ring-4 focus:ring-accent-500/30">
                    </div>
                    <div>
                        <label for="q-destination" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-300">Destino</label>
                        <input id="q-destination" name="destination" type="text" placeholder="Ej. Santiago" class="block w-full rounded-xl border-white/10 bg-white/90 px-4 py-3 text-sm text-ink placeholder:text-slate-400 focus:border-accent-500 focus:ring-4 focus:ring-accent-500/30">
                    </div>
                </div>
                <button type="submit" class="btn-accent w-full">Continuar cotización <x-icon name="arrow-right" class="h-4 w-4" /></button>
            </div>
        </form>
    </div>

    <a href="#nosotros" class="absolute bottom-6 left-1/2 hidden -translate-x-1/2 text-white/60 transition hover:text-white lg:block" aria-label="Bajar">
        <x-icon name="chevron-down" class="h-7 w-7 animate-float" />
    </a>
</section>

{{-- ============ CIFRAS ============ --}}
@if($stats)
<section class="relative z-10 -mt-px bg-brand-700">
    <div class="container-x grid grid-cols-2 divide-white/10 lg:grid-cols-4 lg:divide-x">
        @foreach($stats as $i => $stat)
            <div class="reveal px-4 py-8 text-center sm:py-10" style="--delay: {{ $i * 90 }}ms">
                <p class="font-display text-4xl font-extrabold text-white sm:text-5xl">
                    {{ $stat['prefix'] }}@if($stat['number'] !== null)<span data-count="{{ $stat['number'] }}">{{ $stat['number'] + 0 }}</span>@endif{{ $stat['number'] === null ? $stat['value'] : $stat['suffix'] }}
                </p>
                <p class="mt-2 text-sm font-medium text-brand-100">{{ $stat['label'] }}</p>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- ============ NOSOTROS ============ --}}
<section id="nosotros" class="relative overflow-hidden py-16 sm:py-24">
    <div class="absolute inset-y-0 right-0 -z-10 w-1/2 bg-dots opacity-70"></div>
    <div class="container-x grid items-center gap-16 lg:grid-cols-2">
        <div class="reveal relative">
            @if($introImage)
                <div class="relative overflow-hidden rounded-[2rem] shadow-soft">
                    <img src="{{ $introImage }}" alt="Operación de transporte {{ $site['site_name'] }}" class="aspect-[4/5] w-full object-cover sm:aspect-[5/4] lg:aspect-[4/5]" loading="lazy" decoding="async">
                </div>
            @else
                <div class="grid aspect-[4/5] place-items-center rounded-[2rem] bg-brand-50 text-brand-200"><x-icon name="truck" class="h-24 w-24" /></div>
            @endif
            @if($introImage2)
                <div class="absolute -bottom-10 -right-4 hidden w-56 overflow-hidden rounded-3xl border-8 border-white shadow-soft sm:block lg:-right-10">
                    <img src="{{ $introImage2 }}" alt="" class="aspect-square w-full object-cover" loading="lazy" decoding="async">
                </div>
            @endif
            <div class="absolute -left-4 top-8 rounded-2xl bg-white px-5 py-4 shadow-soft animate-float lg:-left-8">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $site['intro_badge_label'] }}</p>
                <p class="font-display text-lg font-extrabold text-brand-700">{{ $site['intro_badge_value'] }}</p>
            </div>
        </div>

        <div>
            <p class="eyebrow reveal">{{ $intro->subtitle ?? 'Compañía de transporte' }}</p>
            <h2 class="section-title reveal mt-4" style="--delay: 80ms">{{ $intro->title ?? 'Brindamos soluciones de transporte de carga pesada' }}</h2>
            <div class="prose-site reveal mt-6 text-lg" style="--delay: 140ms">
                @foreach($introParagraphs as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
            <ul class="reveal mt-8 grid gap-3 sm:grid-cols-2" style="--delay: 200ms">
                @foreach(Site::lines($site['intro_checklist']) as $item)
                    <li class="flex items-center gap-3 rounded-2xl bg-slate-50 px-4 py-3 text-sm font-semibold text-ink">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-accent-500 text-white"><x-icon name="check" class="h-4 w-4" /></span>{{ $item }}
                    </li>
                @endforeach
            </ul>
            <div class="reveal mt-10 flex flex-wrap items-center gap-6" style="--delay: 260ms">
                <a href="{{ route('about') }}" class="btn-brand">Conoce más <x-icon name="arrow-right" class="h-4 w-4" /></a>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Nuestro lema</p>
                    <p class="font-display font-bold text-ink">{{ $site['slogan'] }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ SERVICIOS ============ --}}
<section class="bg-slate-50 py-16 sm:py-24">
    <div class="container-x">
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <div class="max-w-2xl">
                <p class="eyebrow reveal">{{ $site['services_eyebrow'] }}</p>
                <h2 class="section-title reveal mt-4" style="--delay: 80ms">{{ $site['services_title'] }}</h2>
            </div>
            <a href="{{ route('services') }}" class="btn-outline reveal self-start lg:self-auto">Ver todos los servicios</a>
        </div>

        <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($services->take(6) as $i => $service)
                <a href="{{ route('services.show', $service) }}" class="group reveal card relative flex flex-col overflow-hidden transition duration-500 hover:-translate-y-2 hover:shadow-2xl" style="--delay: {{ ($i % 3) * 100 }}ms">
                    <div class="relative h-56 overflow-hidden bg-brand-50">
                        @if($service->image_path)
                            <img src="{{ Site::image($service->image_path) }}" alt="{{ $service->title }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-110" loading="lazy" decoding="async">
                        @else
                            <div class="grid h-full place-items-center text-brand-200"><x-icon :name="$service->icon ?: 'truck'" class="h-20 w-20" /></div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-ink/70 via-transparent"></div>
                        <span class="absolute left-5 top-5 font-display text-sm font-extrabold text-white/90">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="relative flex flex-1 flex-col p-7 pt-10">
                        <span class="absolute -top-8 left-7 grid h-16 w-16 place-items-center rounded-2xl bg-accent-500 text-white shadow-glow transition duration-500 group-hover:rotate-6 group-hover:bg-brand-700">
                            <x-icon :name="$service->icon ?: 'truck'" class="h-7 w-7" />
                        </span>
                        <h3 class="font-display text-xl font-bold text-ink transition group-hover:text-brand-700">{{ $service->title }}</h3>
                        <p class="mt-3 flex-1 text-sm leading-7 text-slate-500">{{ $service->short_description ?: \Illuminate\Support\Str::limit(strip_tags($service->description), 130) }}</p>
                        <span class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-brand-700">Ver detalle <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" /></span>
                    </div>
                </a>
            @empty
                <p class="text-slate-500">Pronto publicaremos nuestros servicios.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- ============ POR QUÉ ELEGIRNOS ============ --}}
<section class="relative isolate overflow-hidden bg-ink py-16 sm:py-24">
    @if($heroImages->last())
        <img src="{{ $heroImages->last() }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover opacity-20" loading="lazy" decoding="async">
    @endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-ink via-ink/95 to-ink"></div>
    <div class="absolute inset-0 -z-10 bg-grid opacity-40"></div>

    <div class="container-x">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow reveal justify-center">{{ $whyUs->subtitle ?? 'Nuestra diferencia' }}</p>
            <h2 class="reveal mt-4 font-display text-3xl font-extrabold text-white sm:text-4xl lg:text-[2.75rem]" style="--delay: 80ms">{{ $whyUs->title ?? '¿Por qué elegir Group Larams?' }}</h2>
        </div>

        <div class="mt-16 grid gap-6 sm:grid-cols-2 lg:grid-cols-{{ min(count($whyItems), 4) }}">
            @foreach($whyItems as $i => $item)
                <div class="group reveal relative rounded-3xl border border-white/10 bg-white/5 p-8 backdrop-blur transition duration-500 hover:-translate-y-1 hover:border-accent-500/50 hover:bg-white/10" style="--delay: {{ $i * 100 }}ms">
                    <span class="grid h-14 w-14 place-items-center rounded-2xl bg-gradient-to-br from-accent-400 to-accent-600 text-white shadow-glow">
                        <x-icon :name="$whyIcons[$i % count($whyIcons)]" class="h-7 w-7" />
                    </span>
                    <h3 class="mt-6 font-display text-lg font-bold text-white">{{ $item['title'] }}</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-400">{{ $item['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ COBERTURA ============ --}}
<section class="relative overflow-hidden py-16 sm:py-24">
    <div class="container-x grid items-start gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-16">
        <div class="lg:sticky lg:top-28">
            <p class="eyebrow reveal">{{ $coverage->subtitle ?? 'Rutas' }}</p>
            <h2 class="section-title reveal mt-4" style="--delay: 80ms">{{ $coverage->title ?? 'Cobertura en todo Perú y Chile' }}</h2>
            <div class="prose-site reveal mt-6 text-lg" style="--delay: 140ms">
                @foreach(Site::paragraphs($coverage->content ?? '') ?: ['Recorremos el Perú de norte a sur por la Panamericana y todo Chile por la Ruta 5, desde nuestra base en Tacna.', 'Además conectamos tu carga con Bolivia y Argentina a través de los principales pasos de frontera.'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
            <div class="reveal mt-8 flex flex-wrap gap-2" style="--delay: 200ms">
                @foreach($cities as $city)
                    <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-ink shadow-sm">
                        <x-icon name="pin" class="h-4 w-4 text-accent-500" />{{ $city }}
                    </span>
                @endforeach
            </div>
            <a href="{{ route('quote') }}" class="btn-accent reveal mt-10" style="--delay: 260ms">Cotiza tu ruta <x-icon name="arrow-right" class="h-4 w-4" /></a>
        </div>

        {{-- Mapa interactivo de rutas --}}
        <div class="reveal relative" style="--delay: 120ms">
            <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-brand-800 via-brand-900 to-ink p-4 shadow-soft sm:p-8">
                <div class="pointer-events-none absolute inset-0 bg-grid opacity-40"></div>
                @include('partials.route-map')
                <div class="relative mt-4 flex items-center justify-between rounded-2xl bg-white/10 px-4 py-3 text-sm text-white backdrop-blur sm:px-5">
                    <span class="flex items-center gap-2 font-semibold"><span class="h-2.5 w-2.5 animate-pulse rounded-full bg-green-400"></span>{{ $site['coverage_status'] }}</span>
                    <span class="text-slate-300">{{ $site['coverage_days'] }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ PROCESO ============ --}}
<section class="bg-slate-50 py-16 sm:py-24">
    <div class="container-x">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow reveal justify-center">{{ $process->subtitle ?? 'Proceso' }}</p>
            <h2 class="section-title reveal mt-4" style="--delay: 80ms">{{ $process->title ?? 'Así trabajamos' }}</h2>
        </div>

        <div class="relative mt-16 grid gap-10 md:grid-cols-2 lg:grid-cols-{{ min(count($steps), 4) }}">
            <div class="absolute left-[12%] right-[12%] top-10 hidden h-0.5 bg-gradient-to-r from-brand-200 via-accent-300 to-brand-200 lg:block"></div>
            @foreach($steps as $i => $step)
                <div class="reveal relative text-center" style="--delay: {{ $i * 120 }}ms">
                    <div class="relative mx-auto grid h-20 w-20 place-items-center rounded-full bg-white text-brand-700 shadow-soft ring-8 ring-slate-50">
                        <x-icon :name="$stepIcons[$i % count($stepIcons)]" class="h-8 w-8" />
                        <span class="absolute -right-1 -top-1 grid h-8 w-8 place-items-center rounded-full bg-accent-500 font-display text-sm font-extrabold text-white">{{ $i + 1 }}</span>
                    </div>
                    <h3 class="mt-6 font-display text-lg font-bold text-ink">{{ $step['title'] }}</h3>
                    <p class="mx-auto mt-2 max-w-xs text-sm leading-7 text-slate-500">{{ $step['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ FLOTA ============ --}}
@if($fleet->isNotEmpty())
<section class="py-16 sm:py-24">
    <div class="container-x">
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <div class="max-w-2xl">
                <p class="eyebrow reveal">Flota</p>
                <h2 class="section-title reveal mt-4" style="--delay: 80ms">{{ $site['fleet_title'] }}</h2>
            </div>
            <a href="{{ route('fleet') }}" class="btn-outline reveal self-start lg:self-auto">Ver toda la flota</a>
        </div>
        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($fleet as $i => $unit)
                @include('public.partials.fleet-card', ['unit' => $unit, 'i' => $i])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ GALERÍA ============ --}}
@if($gallery->count() >= 4)
<section class="overflow-hidden pb-4 pt-8" aria-label="Galería de operaciones">
    <div class="flex w-max animate-marquee gap-4 hover:[animation-play-state:paused]">
        @foreach($gallery->concat($gallery) as $image)
            <img src="{{ Site::image($image) }}" alt="Operación {{ $site['site_name'] }}" class="h-56 w-80 rounded-3xl object-cover sm:h-64 sm:w-96" loading="lazy" decoding="async">
        @endforeach
    </div>
</section>
@endif

@include('partials.cta', ['cta' => $cta])

@endsection
