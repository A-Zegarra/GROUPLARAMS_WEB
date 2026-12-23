@extends('layouts.public')

@php
    use App\Support\Site;
    $company = $sections['company'] ?? null;
    $values = Site::lines($site['values']);
    $images = $gallery->map(fn ($p) => Site::image($p));
    $valueIcons = ['shield', 'users', 'clock', 'eye', 'trending', 'star'];
@endphp

@section('title', $banner->title ?? 'Conócenos')

@section('content')
@include('partials.page-hero', ['title' => 'Nuestra empresa', 'eyebrow' => 'Conócenos', 'fallbackImage' => $images[0] ?? null, 'crumb' => 'Conócenos'])

<section class="py-16 sm:py-24">
    <div class="container-x grid items-center gap-16 lg:grid-cols-2">
        <div class="reveal relative grid grid-cols-2 gap-4">
            @php $about = Site::image($company->image_path ?? null) ?? ($images[1] ?? null); @endphp
            @if($about)
                <img src="{{ $about }}" alt="Equipo {{ $site['site_name'] }}" class="col-span-2 aspect-[16/10] w-full rounded-[2rem] object-cover shadow-soft" loading="lazy" decoding="async">
            @endif
            @foreach($images->slice(2, 2) as $img)
                <img src="{{ $img }}" alt="" class="aspect-square w-full rounded-3xl object-cover shadow-soft" loading="lazy" decoding="async">
            @endforeach
        </div>
        <div>
            <p class="eyebrow reveal">{{ $company->subtitle ?? 'Nuestra empresa' }}</p>
            <h2 class="section-title reveal mt-4" style="--delay: 80ms">{{ $company->title ?? 'Quiénes somos' }}</h2>
            <div class="prose-site reveal mt-6 text-lg" style="--delay: 140ms">
                @foreach(preg_split('/\R{2,}/', trim($company->content ?? $site['company_summary'])) as $p)
                    <p>{!! nl2br(e($p)) !!}</p>
                @endforeach
            </div>
            <div class="reveal mt-8 rounded-3xl border-l-4 border-accent-500 bg-slate-50 p-6" style="--delay: 200ms">
                <p class="font-display text-xl font-bold text-ink">{{ $site['slogan'] }}</p>
                <p class="mt-1 font-semibold text-accent-600">{{ $site['slogan_secondary'] }}</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-50 py-16 sm:py-24">
    <div class="container-x grid gap-6 lg:grid-cols-2">
        @foreach([['target', 'Misión', $site['mission']], ['eye', 'Visión', $site['vision']]] as $i => [$icon, $label, $text])
            <div class="group reveal relative overflow-hidden rounded-[2rem] {{ $i ? 'bg-ink' : 'bg-brand-700' }} p-10 text-white shadow-soft" style="--delay: {{ $i * 120 }}ms">
                <div class="absolute -right-12 -top-12 h-48 w-48 rounded-full bg-accent-500/20 blur-2xl transition duration-700 group-hover:scale-150"></div>
                <span class="relative grid h-16 w-16 place-items-center rounded-2xl bg-accent-500 text-white shadow-glow"><x-icon :name="$icon" class="h-8 w-8" /></span>
                <h2 class="relative mt-8 font-display text-3xl font-extrabold text-white">{{ $label }}</h2>
                <p class="relative mt-4 text-lg leading-8 text-white/80">{{ $text }}</p>
            </div>
        @endforeach
    </div>
</section>

@if($values)
<section class="py-16 sm:py-24">
    <div class="container-x">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow reveal justify-center">Valores</p>
            <h2 class="section-title reveal mt-4" style="--delay: 80ms">Lo que nos mueve</h2>
        </div>
        <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-{{ min(count($values), 4) == 4 ? '5' : min(count($values), 4) }}">
            @foreach($values as $i => $value)
                <div class="reveal card p-7 text-center transition duration-500 hover:-translate-y-1" style="--delay: {{ $i * 80 }}ms">
                    <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-brand-50 text-brand-700"><x-icon :name="$valueIcons[$i % count($valueIcons)]" class="h-7 w-7" /></span>
                    <h3 class="mt-5 font-display text-lg font-bold">{{ $value }}</h3>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($images->count())
<section class="pb-8" x-data="lightbox(@js($images->values()))">
    <div class="container-x">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow reveal justify-center">Galería</p>
            <h2 class="section-title reveal mt-4">{{ $site['about_gallery_title'] }}</h2>
        </div>
        <div class="mt-12 columns-2 gap-4 md:columns-3 lg:columns-4">
            @foreach($images as $i => $img)
                <button type="button" @click="show({{ $i }})" class="reveal group relative mb-4 block w-full overflow-hidden rounded-3xl" style="--delay: {{ ($i % 4) * 60 }}ms">
                    <img src="{{ $img }}" alt="Operación {{ $i + 1 }}" class="w-full transition duration-700 group-hover:scale-110" loading="lazy" decoding="async">
                    <span class="absolute inset-0 grid place-items-center bg-ink/0 text-white opacity-0 transition group-hover:bg-ink/40 group-hover:opacity-100"><x-icon name="search" class="h-8 w-8" /></span>
                </button>
            @endforeach
        </div>
    </div>
    @include('public.partials.lightbox')
</section>
@endif

@include('partials.cta')
@endsection
