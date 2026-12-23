@props(['dark' => false, 'size' => 'md'])
@php
    $brand = \App\Support\Site::brand();
    $icon = \App\Support\Site::logoIcon();
    $isDefaultIcon = str_ends_with($icon, '/images/logo-lr.png');
    $iconClass = ['sm' => 'h-9', 'md' => 'h-10 sm:h-12', 'lg' => 'h-14'][$size] ?? 'h-10 sm:h-12';
    $mainClass = ['sm' => 'text-lg', 'md' => 'text-xl sm:text-2xl', 'lg' => 'text-3xl'][$size] ?? 'text-xl sm:text-2xl';
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 sm:gap-3']) }}>
    <span class="{{ $dark ? 'rounded-xl bg-white p-1.5' : '' }} shrink-0">
        @if($isDefaultIcon)
            <picture>
                <source srcset="{{ asset('images/logo-lr.webp') }}" type="image/webp">
                <img src="{{ $icon }}" alt="" class="{{ $iconClass }} w-auto" width="185" height="128">
            </picture>
        @else
            <img src="{{ $icon }}" alt="" class="{{ $iconClass }} w-auto object-contain">
        @endif
    </span>
    <span class="flex flex-col leading-none">
        @if($brand['top'])
            <span class="text-[10px] font-extrabold uppercase tracking-[0.32em] {{ $dark ? 'text-brand-200' : 'text-brand-700' }} sm:text-[11px]">{{ $brand['top'] }}</span>
        @endif
        <span class="font-display {{ $mainClass }} font-extrabold uppercase tracking-tight {{ $dark ? 'text-white' : 'text-brand-700' }}">{{ $brand['main'] }}</span>
        <span class="mt-0.5 text-[9px] font-bold uppercase tracking-[0.2em] text-accent-500 sm:text-[10px]">{{ $brand['tagline'] }}</span>
    </span>
</span>
