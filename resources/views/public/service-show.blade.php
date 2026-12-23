@extends('layouts.public')

@php use App\Support\Site; @endphp

@section('title', $service->title)
@section('description', $service->short_description ?: \Illuminate\Support\Str::limit(strip_tags($service->description), 155))

@section('content')
@include('partials.page-hero', [
    'banner' => null,
    'title' => $service->title,
    'eyebrow' => 'Servicio',
    'text' => $service->short_description,
    'fallbackImage' => Site::image($service->image_path),
    'parent' => ['url' => route('services'), 'label' => 'Servicios'],
])

<section class="py-16 sm:py-24">
    <div class="container-x grid gap-12 lg:grid-cols-[1fr_380px]">
        <div>
            @if($service->image_path)
                <img src="{{ Site::image($service->image_path) }}" alt="{{ $service->title }}" class="reveal mb-10 aspect-[16/9] w-full rounded-[2rem] object-cover shadow-soft">
            @endif
            <div class="prose-site reveal text-lg">
                @foreach(preg_split('/\R{2,}/', trim($service->description ?: $service->short_description ?: '')) as $p)
                    @if(trim($p) !== '')<p>{!! nl2br(e($p)) !!}</p>@endif
                @endforeach
            </div>
            <div class="reveal mt-10 grid gap-4 sm:grid-cols-3">
                @foreach(Site::lines($site['service_features']) as $k => $label)
                    @php $icon = ['shield', 'route', 'clock', 'check-circle', 'star', 'users'][$k % 6]; @endphp
                    <div class="flex items-center gap-3 rounded-2xl bg-slate-50 p-4 font-semibold text-ink">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-white text-accent-500 shadow-sm"><x-icon :name="$icon" /></span>{{ $label }}
                    </div>
                @endforeach
            </div>
        </div>

        <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
            <div class="reveal rounded-3xl bg-brand-700 p-8 text-white shadow-soft">
                <h2 class="font-display text-2xl font-bold text-white">¿Necesitas este servicio?</h2>
                <p class="mt-3 text-brand-100">Te enviamos una cotización a la medida de tu carga.</p>
                <a href="{{ route('quote', ['service' => $service->slug]) }}" class="btn-accent mt-6 w-full">Cotizar ahora</a>
                @if($wa = Site::whatsappUrl('Hola, quisiera cotizar el servicio: ' . $service->title))
                    <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn-ghost mt-3 w-full">Escribir por WhatsApp</a>
                @endif
            </div>
            @if($others->isNotEmpty())
                <div class="reveal card p-6">
                    <h3 class="font-display text-lg font-bold">Otros servicios</h3>
                    <ul class="mt-4 divide-y divide-slate-100">
                        @foreach($others as $other)
                            <li>
                                <a href="{{ route('services.show', $other) }}" class="group flex items-center justify-between gap-3 py-3 text-sm font-semibold text-slate-600 hover:text-brand-700">
                                    <span class="flex items-center gap-3"><x-icon :name="$other->icon ?: 'truck'" class="h-4 w-4 text-accent-500" />{{ $other->title }}</span>
                                    <x-icon name="chevron-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>
    </div>
</section>
@endsection
