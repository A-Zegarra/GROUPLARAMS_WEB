@extends('layouts.public')

@php
    use App\Support\Site;
    $intro = $sections['intro'] ?? null;
    $wa = Site::whatsappUrl();
@endphp

@section('title', $banner->title ?? 'Contacto')

@section('content')
@include('partials.page-hero', ['title' => 'Ponte en contacto con nosotros', 'eyebrow' => 'Contacto', 'text' => 'Estamos listos para atender tu consulta.', 'crumb' => 'Contacto'])

<section class="relative z-10 -mt-12">
    <div class="container-x grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach([
            ['phone', 'Llámanos', $site['phone'], Site::phoneUrl()],
            ['mail', 'Escríbenos', $site['email'], 'mailto:' . $site['email']],
            ['pin', 'Visítanos', $site['address'], 'https://www.google.com/maps/search/?api=1&query=' . urlencode($site['map_query'] ?: $site['address'])],
            ['clock', 'Horario', $site['schedule'], null],
        ] as $i => [$icon, $label, $value, $url])
            <div class="reveal card flex min-w-0 items-start gap-4 p-5 sm:p-6" style="--delay: {{ $i * 80 }}ms">
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-accent-500 text-white"><x-icon :name="$icon" /></span>
                <div class="min-w-0">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ $label }}</p>
                    @if($url)
                        <a href="{{ $url }}" @if(str_starts_with($url, 'http')) target="_blank" rel="noopener" @endif class="mt-1 block font-semibold text-ink [overflow-wrap:anywhere] hover:text-brand-700">{{ $value }}</a>
                    @else
                        <p class="mt-1 font-semibold text-ink">{{ $value }}</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</section>

<section class="py-16 sm:py-24">
    <div class="container-x grid gap-12 lg:grid-cols-[1fr_1.2fr]">
        <div>
            <p class="eyebrow reveal">{{ $intro->subtitle ?? '¿Necesitas ayuda?' }}</p>
            <h2 class="section-title reveal mt-4">{{ $intro->title ?? 'No dudes en escribirnos' }}</h2>
            <p class="reveal mt-5 text-lg leading-8 text-slate-500">{{ $site['contact_text'] }}</p>

            <div class="reveal mt-8 space-y-3">
                <a href="{{ route('quote') }}" class="group flex items-center justify-between rounded-2xl bg-brand-700 p-5 text-white transition hover:bg-brand-800">
                    <span class="flex items-center gap-4"><span class="grid h-11 w-11 place-items-center rounded-xl bg-white/15"><x-icon name="calculator" /></span><span><span class="block font-bold">¿Necesitas un precio?</span><span class="text-sm text-brand-100">Usa el cotizador en línea</span></span></span>
                    <x-icon name="arrow-right" class="transition group-hover:translate-x-1" />
                </a>
                @if($wa)
                    <a href="{{ $wa }}" target="_blank" rel="noopener" class="group flex items-center justify-between rounded-2xl bg-[#25D366] p-5 text-white transition hover:brightness-95">
                        <span class="flex items-center gap-4"><span class="grid h-11 w-11 place-items-center rounded-xl bg-white/20"><x-icon name="chat" /></span><span><span class="block font-bold">Respuesta inmediata</span><span class="text-sm text-white/80">Escríbenos por WhatsApp</span></span></span>
                        <x-icon name="arrow-right" class="transition group-hover:translate-x-1" />
                    </a>
                @endif
            </div>

            <div class="reveal mt-8 overflow-hidden rounded-3xl shadow-soft">
                <iframe title="Ubicación de {{ $site['site_name'] }}" src="https://www.google.com/maps?q={{ urlencode($site['map_query'] ?: $site['address']) }}&output=embed" class="h-72 w-full border-0" loading="lazy" decoding="async" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>

        <div class="reveal card p-6 sm:p-10" id="formulario">
            @if(session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl bg-green-50 p-4 text-green-700">
                    <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0" /><p class="font-semibold">{{ session('success') }}</p>
                </div>
            @endif
            <h3 class="font-display text-2xl font-bold">Envíanos un mensaje</h3>
            <p class="mt-2 text-sm text-slate-500">Los campos con * son obligatorios.</p>
            <form action="{{ route('contact.store') }}#formulario" method="POST" class="mt-8 grid gap-5 sm:grid-cols-2">
                @csrf
                <input type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                <div>
                    <label for="name" class="field-label">Nombre *</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required class="field" autocomplete="name">
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="field-label">Correo *</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required class="field" autocomplete="email">
                    @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="phone" class="field-label">Teléfono</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" class="field" autocomplete="tel">
                </div>
                <div>
                    <label for="subject" class="field-label">Asunto</label>
                    <input id="subject" name="subject" type="text" value="{{ old('subject') }}" class="field">
                </div>
                <div class="sm:col-span-2">
                    <label for="message" class="field-label">Mensaje *</label>
                    <textarea id="message" name="message" rows="6" required class="field">{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="btn-accent w-full sm:w-auto"><x-icon name="send" class="h-4 w-4" />Enviar mensaje</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
