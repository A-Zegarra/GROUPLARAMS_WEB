@extends('layouts.public')

@php use App\Support\Site; @endphp

@section('title', $banner->title ?? 'Servicios')

@section('content')
@include('partials.page-hero', ['title' => 'Nuestros servicios', 'eyebrow' => 'Servicios', 'fallbackImage' => Site::image($services->firstWhere('image_path')?->image_path), 'crumb' => 'Servicios'])

<section class="py-16 sm:py-24">
    <div class="container-x space-y-24">
        @forelse($services as $i => $service)
            <article class="grid items-center gap-12 lg:grid-cols-2">
                <div class="reveal relative {{ $i % 2 ? 'lg:order-2' : '' }}">
                    <div class="overflow-hidden rounded-[2rem] bg-brand-50 shadow-soft">
                        @if($service->image_path)
                            <img src="{{ Site::image($service->image_path) }}" alt="{{ $service->title }}" class="aspect-[4/3] w-full object-cover transition duration-700 hover:scale-105" loading="lazy" decoding="async">
                        @else
                            <div class="grid aspect-[4/3] place-items-center text-brand-200"><x-icon :name="$service->icon ?: 'truck'" class="h-24 w-24" /></div>
                        @endif
                    </div>
                    <span class="absolute -bottom-6 {{ $i % 2 ? '-left-4 lg:-left-6' : '-right-4 lg:-right-6' }} grid h-24 w-24 place-items-center rounded-3xl bg-accent-500 font-display text-3xl font-extrabold text-white shadow-glow">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="{{ $i % 2 ? 'lg:order-1' : '' }}">
                    <span class="reveal grid h-14 w-14 place-items-center rounded-2xl bg-brand-50 text-brand-700"><x-icon :name="$service->icon ?: 'truck'" class="h-7 w-7" /></span>
                    <h2 class="section-title reveal mt-6" style="--delay: 80ms">{{ $service->title }}</h2>
                    @if($service->short_description)
                        <p class="reveal mt-4 text-lg font-medium leading-8 text-ink/80" style="--delay: 120ms">{{ $service->short_description }}</p>
                    @endif
                    @if($service->description && $service->description !== $service->short_description)
                        <div class="prose-site reveal mt-4" style="--delay: 160ms">
                            @foreach(preg_split('/\R{2,}/', trim($service->description)) as $p)
                                <p>{!! nl2br(e($p)) !!}</p>
                            @endforeach
                        </div>
                    @endif
                    <div class="reveal mt-8 flex flex-wrap gap-3" style="--delay: 200ms">
                        <a href="{{ route('quote', ['service' => $service->slug]) }}" class="btn-accent">Cotizar este servicio</a>
                        <a href="{{ route('services.show', $service) }}" class="btn-outline">Ver detalle</a>
                    </div>
                </div>
            </article>
        @empty
            <p class="text-center text-slate-500">Pronto publicaremos nuestros servicios.</p>
        @endforelse
    </div>
</section>

<section class="bg-ink py-16">
    <div class="container-x grid items-center gap-8 md:grid-cols-[1fr_auto]">
        <div class="flex min-w-0 items-center gap-4 sm:gap-5">
            <span class="grid h-16 w-16 shrink-0 place-items-center rounded-2xl bg-accent-500 text-white"><x-icon name="phone" class="h-7 w-7" /></span>
            <div>
                <p class="text-sm text-slate-400">Llámanos en cualquier momento</p>
                <a href="{{ Site::phoneUrl() }}" class="font-display text-xl font-extrabold text-white hover:text-accent-400 sm:text-3xl">{{ $site['phone'] }}</a>
            </div>
        </div>
        <a href="mailto:{{ $site['email'] }}" class="btn-ghost max-w-full [overflow-wrap:anywhere]"><x-icon name="mail" class="h-4 w-4" />{{ $site['email'] }}</a>
    </div>
</section>

@include('partials.cta')
@endsection
