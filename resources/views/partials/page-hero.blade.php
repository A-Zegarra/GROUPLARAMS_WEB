@php
    $heroImage = \App\Support\Site::image($banner->image_path ?? null) ?? ($fallbackImage ?? null);
    $heroTitle = $banner->title ?? $title;
    $heroEyebrow = $banner->subtitle ?? ($eyebrow ?? null);
    $heroText = $banner->description ?? ($text ?? null);
    $overlay = (($banner->overlay_opacity ?? 60) / 100);
@endphp
<section class="relative isolate overflow-hidden bg-ink">
    @if($heroImage)
        <img src="{{ $heroImage }}" alt="" class="absolute inset-0 -z-20 h-full w-full animate-kenburns object-cover">
    @endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-ink via-ink/80 to-brand-900/40" style="opacity: {{ max($overlay, 0.55) }}"></div>
    <div class="absolute inset-0 -z-10 bg-grid opacity-40"></div>
    <div class="pointer-events-none absolute -bottom-24 -right-24 -z-10 h-72 w-72 rounded-full bg-accent-500/30 blur-3xl"></div>

    <div class="container-x py-20 sm:py-24 lg:py-28">
        <nav class="reveal mb-6 flex items-center gap-2 text-xs font-semibold text-slate-300" aria-label="Ruta">
            <a href="{{ route('home') }}" class="hover:text-white">Inicio</a>
            <x-icon name="chevron-right" class="h-3.5 w-3.5" />
            @isset($parent)
                <a href="{{ $parent['url'] }}" class="hover:text-white">{{ $parent['label'] }}</a>
                <x-icon name="chevron-right" class="h-3.5 w-3.5" />
            @endisset
            <span class="text-accent-400">{{ $crumb ?? $heroTitle }}</span>
        </nav>
        @if($heroEyebrow)
            <p class="eyebrow reveal">{{ $heroEyebrow }}</p>
        @endif
        <h1 class="reveal mt-4 max-w-3xl font-display text-4xl font-extrabold leading-tight text-white sm:text-5xl lg:text-6xl" style="--delay: 80ms">{{ $heroTitle }}</h1>
        @if($heroText)
            <p class="reveal mt-6 max-w-2xl text-lg leading-8 text-slate-300" style="--delay: 160ms">{{ $heroText }}</p>
        @endif
    </div>
</section>
