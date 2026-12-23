@php
    $cta = $cta ?? null;
@endphp
<section class="relative py-14 sm:py-20">
    <div class="container-x">
        <div class="reveal relative isolate overflow-hidden rounded-[2rem] bg-brand-700 px-6 py-14 shadow-soft sm:px-12 lg:flex lg:items-center lg:justify-between lg:px-16">
            <div class="absolute inset-0 -z-10 bg-grid opacity-50"></div>
            <div class="absolute -right-16 -top-24 -z-10 h-80 w-80 rounded-full bg-accent-500/40 blur-3xl"></div>
            <svg class="absolute bottom-0 left-0 -z-10 w-full text-brand-800/60" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true"><path fill="currentColor" d="M0 80 C 300 20 600 140 1200 40 L1200 120 L0 120 Z"/></svg>
            <div class="max-w-2xl">
                <p class="eyebrow !text-accent-300 before:!bg-accent-300">{{ $cta->subtitle ?? 'Solicita tu cotización' }}</p>
                <h2 class="mt-4 font-display text-3xl font-extrabold leading-tight text-white sm:text-4xl">{{ $cta->title ?? '¿Listo para mover tu carga?' }}</h2>
                <p class="mt-4 text-lg leading-8 text-brand-100">{{ $cta->content ?? 'Cuéntanos qué necesitas y te responderemos con una propuesta a la medida de tu operación.' }}</p>
            </div>
            <div class="mt-8 flex flex-wrap gap-3 lg:mt-0 lg:shrink-0">
                <a href="{{ route('quote') }}" class="btn-accent"><x-icon name="calculator" class="h-4 w-4" />Cotizar ahora</a>
                @if($wa = \App\Support\Site::whatsappUrl())
                    <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn-ghost">WhatsApp</a>
                @endif
            </div>
        </div>
    </div>
</section>
