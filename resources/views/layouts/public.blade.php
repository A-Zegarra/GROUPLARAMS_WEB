@php
    use App\Support\Site;

    $siteName = $site['site_name'];
    $logo = Site::logo();
    $logoLight = Site::logo(true);
    $whatsapp = Site::whatsappUrl();
    $socials = Site::socials();
    $navItems = [
        ['route' => 'home', 'label' => 'Inicio', 'match' => 'home'],
        ['route' => 'about', 'label' => 'Conócenos', 'match' => 'about'],
        ['route' => 'services', 'label' => 'Servicios', 'match' => 'services*'],
        ['route' => 'fleet', 'label' => 'Flota', 'match' => 'fleet'],
        ['route' => 'contact', 'label' => 'Contacto', 'match' => 'contact'],
    ];
    $pageTitle = trim($__env->yieldContent('title'));
    $metaDescription = trim($__env->yieldContent('description')) ?: $site['company_summary'];
    $footerServices = Site::footerServices();
@endphp
<!DOCTYPE html>
<html lang="es" class="scroll-pt-24">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="format-detection" content="telephone=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>{{ $pageTitle ? $pageTitle . ' | ' . $siteName : $siteName . ' | ' . $site['site_tagline'] }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="theme-color" content="#0044a5">
    <meta name="nav-layout" content="public">
    <meta property="og:title" content="{{ $pageTitle ?: $siteName }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:type" content="website">
    @if($logo)
        <meta property="og:image" content="{{ $logo }}">
        <link rel="icon" href="{{ $logo }}">
    @endif
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|sora:600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white pb-[calc(4.5rem+env(safe-area-inset-bottom))] lg:pb-0" x-data="{ scrolled: false, menu: false }" @scroll.window.passive="scrolled = window.scrollY > 40" @nav-load.document="menu = false">

    {{-- Barra superior --}}
    <div class="hidden bg-ink text-xs text-slate-300 lg:block">
        <div class="container-x flex h-10 items-center justify-between">
            <div class="flex items-center gap-6">
                <span class="flex items-center gap-2"><x-icon name="pin" class="h-3.5 w-3.5 text-accent-500" />{{ $site['address'] }}</span>
                <span class="flex items-center gap-2"><x-icon name="clock" class="h-3.5 w-3.5 text-accent-500" />{{ $site['schedule'] }}</span>
            </div>
            <div class="flex items-center gap-6">
                @if($site['phone'])
                    <a href="{{ Site::phoneUrl() }}" class="flex items-center gap-2 transition hover:text-white"><x-icon name="phone" class="h-3.5 w-3.5 text-accent-500" />{{ $site['phone'] }}</a>
                @endif
                @if($site['email'])
                    <a href="mailto:{{ $site['email'] }}" class="flex items-center gap-2 transition hover:text-white"><x-icon name="mail" class="h-3.5 w-3.5 text-accent-500" />{{ $site['email'] }}</a>
                @endif
                @foreach($socials as $network => $url)
                    <a href="{{ $url }}" target="_blank" rel="noopener" class="transition hover:text-white" aria-label="{{ ucfirst($network) }}"><x-icon :name="$network" class="h-3.5 w-3.5" /></a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Navegación --}}
    <header class="sticky top-0 z-50 transition-all duration-300"
            :class="scrolled ? 'bg-white/90 shadow-soft backdrop-blur-xl' : 'bg-white'">
        <div class="container-x flex items-center justify-between transition-all duration-300" :class="scrolled ? 'h-16' : 'h-20'">
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="{{ $siteName }} - inicio">
                @if($logo)
                    <img src="{{ $logo }}" alt="{{ $siteName }}" class="w-auto object-contain transition-all duration-300" :class="scrolled ? 'h-11' : 'h-14'">
                @else
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-brand-700 font-display text-lg font-extrabold text-white">LR</span>
                @endif
                <span class="hidden leading-tight sm:block">
                    <span class="block font-display text-lg font-extrabold text-brand-700">{{ $siteName }}</span>
                    <span class="block text-[11px] font-semibold uppercase tracking-[0.18em] text-accent-500">{{ $site['site_tagline'] }}</span>
                </span>
            </a>

            <nav class="hidden items-center gap-8 lg:flex" aria-label="Principal" data-nav-part="nav">
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}" class="nav-link {{ request()->routeIs($item['match']) ? 'is-active' : '' }}">{{ $item['label'] }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('quote') }}" class="btn-accent hidden px-5 py-3 lg:inline-flex">
                    <x-icon name="calculator" class="h-4 w-4" /> Cotizar ahora
                </a>
                @if($site['phone'])
                    <a href="{{ Site::phoneUrl() }}" class="hidden items-center gap-2 rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-bold text-brand-700 md:flex lg:hidden"><x-icon name="phone" class="h-4 w-4" />{{ $site['phone'] }}</a>
                @endif
                <button type="button" class="grid h-11 w-11 place-items-center rounded-xl border border-slate-200 text-ink lg:hidden" @click="menu = true" aria-label="Abrir menú">
                    <x-icon name="menu" />
                </button>
            </div>
        </div>
    </header>

    {{-- Menú móvil --}}
    <div x-cloak x-show="menu" class="fixed inset-0 z-[60] lg:hidden" @keydown.escape.window="menu = false">
        <div x-show="menu" x-transition.opacity class="absolute inset-0 bg-ink/60 backdrop-blur-sm" @click="menu = false"></div>
        <aside x-show="menu"
               x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
               x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
               class="absolute right-0 top-0 flex h-full w-80 max-w-[85%] flex-col overflow-y-auto bg-white p-6 pt-[max(1.5rem,env(safe-area-inset-top))] pb-[max(1.5rem,env(safe-area-inset-bottom))] shadow-2xl">
            <div class="mb-8 flex items-center justify-between">
                <span class="font-display text-lg font-extrabold text-brand-700">{{ $siteName }}</span>
                <button type="button" class="grid h-10 w-10 place-items-center rounded-xl bg-slate-100" @click="menu = false" aria-label="Cerrar menú"><x-icon name="x" /></button>
            </div>
            <nav class="flex flex-col gap-1" data-nav-part="nav-mobile">
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}" class="rounded-xl px-4 py-3 font-semibold {{ request()->routeIs($item['match']) ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">{{ $item['label'] }}</a>
                @endforeach
            </nav>
            <a href="{{ route('quote') }}" class="btn-accent mt-6">Cotizar ahora</a>
            <div class="mt-auto space-y-3 text-sm text-slate-500">
                <p class="flex items-center gap-2"><x-icon name="phone" class="h-4 w-4 text-accent-500" />{{ $site['phone'] }}</p>
                <p class="flex items-center gap-2"><x-icon name="mail" class="h-4 w-4 text-accent-500" />{{ $site['email'] }}</p>
            </div>
        </aside>
    </div>

    <main data-nav-part="main">
        @yield('content')
    </main>

    {{-- Pie de página --}}
    <footer class="relative overflow-hidden bg-ink text-slate-400">
        <div class="pointer-events-none absolute inset-0 bg-grid opacity-60"></div>
        <div class="pointer-events-none absolute -right-40 -top-40 h-96 w-96 rounded-full bg-brand-700/30 blur-3xl"></div>

        <div class="container-x relative grid gap-12 py-16 md:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1.2fr]">
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    @if($logoLight)
                        <img src="{{ $logoLight }}" alt="{{ $siteName }}" class="h-14 w-auto">
                    @elseif($logo)
                        <span class="rounded-2xl bg-white p-2"><img src="{{ $logo }}" alt="{{ $siteName }}" class="h-12 w-auto"></span>
                    @endif
                    <span class="font-display text-xl font-extrabold text-white">{{ $siteName }}</span>
                </a>
                <p class="mt-5 max-w-sm text-sm leading-7">{{ $site['company_summary'] }}</p>
                <p class="mt-4 text-sm font-semibold text-accent-400">{{ $site['slogan_secondary'] }}</p>
                @if($socials)
                    <div class="mt-6 flex gap-3">
                        @foreach($socials as $network => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}" class="grid h-10 w-10 place-items-center rounded-full border border-white/10 text-white transition hover:border-accent-500 hover:bg-accent-500"><x-icon :name="$network" class="h-4 w-4" /></a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <h4 class="mb-5 font-display text-sm font-bold uppercase tracking-widest text-white">Navegación</h4>
                <ul class="space-y-3 text-sm">
                    @foreach($navItems as $item)
                        <li><a href="{{ route($item['route']) }}" class="transition hover:text-accent-400">{{ $item['label'] }}</a></li>
                    @endforeach
                    <li><a href="{{ route('quote') }}" class="transition hover:text-accent-400">Cotizar</a></li>
                </ul>
            </div>

            <div>
                <h4 class="mb-5 font-display text-sm font-bold uppercase tracking-widest text-white">Servicios</h4>
                <ul class="space-y-3 text-sm">
                    @forelse($footerServices as $service)
                        <li><a href="{{ route('services.show', $service['slug']) }}" class="transition hover:text-accent-400">{{ $service['title'] }}</a></li>
                    @empty
                        <li>Transporte de carga pesada</li>
                    @endforelse
                </ul>
            </div>

            <div>
                <h4 class="mb-5 font-display text-sm font-bold uppercase tracking-widest text-white">Contacto</h4>
                <ul class="space-y-4 text-sm">
                    <li class="flex gap-3"><x-icon name="pin" class="mt-0.5 h-4 w-4 shrink-0 text-accent-500" />{{ $site['address'] }}</li>
                    <li class="flex gap-3"><x-icon name="phone" class="mt-0.5 h-4 w-4 shrink-0 text-accent-500" /><a href="{{ Site::phoneUrl() }}" class="hover:text-white">{{ $site['phone'] }}</a></li>
                    <li class="flex gap-3"><x-icon name="mail" class="mt-0.5 h-4 w-4 shrink-0 text-accent-500" /><a href="mailto:{{ $site['email'] }}" class="break-all hover:text-white">{{ $site['email'] }}</a></li>
                    <li class="flex gap-3"><x-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0 text-accent-500" />{{ $site['schedule'] }}</li>
                </ul>
            </div>
        </div>

        <div class="relative border-t border-white/10">
            <div class="container-x flex flex-col items-center justify-between gap-3 py-6 text-xs sm:flex-row">
                <p>© {{ date('Y') }} {{ $siteName }}. Todos los derechos reservados.</p>
                <p class="font-semibold text-slate-300">{{ $site['slogan'] }}</p>
            </div>
        </div>
    </footer>

    {{-- Botones flotantes --}}
    <div class="fixed bottom-[calc(5.5rem+env(safe-area-inset-bottom))] right-4 z-40 flex flex-col items-end gap-3 lg:bottom-5 lg:right-5">
        <button type="button" x-cloak x-show="scrolled" x-transition
                @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                class="grid h-11 w-11 place-items-center rounded-full bg-white text-brand-700 shadow-soft ring-1 ring-slate-200 transition hover:-translate-y-0.5"
                aria-label="Volver arriba">
            <x-icon name="arrow-up" class="h-5 w-5" />
        </button>
        @if($whatsapp)
            <a href="{{ $whatsapp }}" target="_blank" rel="noopener"
               class="group hidden items-center gap-3 rounded-full bg-[#25D366] lg:flex py-3 pl-3 pr-3 text-white shadow-lg shadow-green-500/30 transition hover:-translate-y-0.5 hover:pr-5"
               aria-label="Escríbenos por WhatsApp">
                <span class="relative grid h-9 w-9 place-items-center">
                    <span class="absolute inset-0 animate-ping rounded-full bg-white/30"></span>
                    <svg viewBox="0 0 32 32" class="relative h-7 w-7 fill-current" aria-hidden="true"><path d="M16.04 3C9 3 3.3 8.7 3.3 15.73c0 2.25.6 4.45 1.72 6.38L3.2 29l7.08-1.78a12.7 12.7 0 0 0 5.76 1.4h.01c7.03 0 12.74-5.7 12.74-12.73C28.79 8.7 23.08 3 16.04 3Zm0 23.3h-.01c-1.9 0-3.77-.5-5.4-1.47l-.39-.23-4.2 1.06 1.12-4.1-.25-.42a10.53 10.53 0 0 1-1.62-5.6c0-5.85 4.76-10.6 10.62-10.6 2.84 0 5.5 1.1 7.5 3.11a10.53 10.53 0 0 1 3.1 7.5c0 5.85-4.76 10.6-10.6 10.6Zm5.82-7.94c-.32-.16-1.88-.93-2.17-1.03-.29-.11-.5-.16-.72.16-.21.32-.82 1.03-1 1.24-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.59a9.62 9.62 0 0 1-1.78-2.2c-.18-.32-.02-.5.14-.65.14-.15.32-.37.48-.56.16-.18.21-.32.32-.53.1-.21.05-.4-.03-.56-.08-.16-.72-1.73-.98-2.37-.26-.62-.52-.53-.72-.54h-.61c-.21 0-.56.08-.85.4-.29.32-1.11 1.09-1.11 2.65 0 1.57 1.14 3.08 1.3 3.3.16.2 2.24 3.43 5.43 4.81.76.33 1.35.52 1.81.67.76.24 1.46.2 2 .12.62-.09 1.88-.77 2.15-1.51.26-.74.26-1.38.18-1.51-.08-.13-.29-.21-.61-.37Z"/></svg>
                </span>
                <span class="max-w-0 overflow-hidden whitespace-nowrap text-sm font-bold transition-all duration-300 group-hover:max-w-[10rem]">¿Hablamos?</span>
            </a>
        @endif
    </div>

    {{-- Barra de acciones en celular y tablet --}}
    <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white/95 pb-[env(safe-area-inset-bottom)] shadow-[0_-8px_30px_-12px_rgba(7,29,68,.25)] backdrop-blur-xl lg:hidden" aria-label="Acciones rápidas">
        <div class="mx-auto grid max-w-xl grid-cols-4">
            <a href="{{ route('home') }}" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold {{ request()->routeIs('home') ? 'text-brand-700' : 'text-slate-500' }}"><x-icon name="home" class="h-5 w-5" />Inicio</a>
            @if($site['phone'])
                <a href="{{ Site::phoneUrl() }}" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold text-slate-500"><x-icon name="phone" class="h-5 w-5" />Llamar</a>
            @endif
            @if($whatsapp)
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold text-[#1da851]"><svg viewBox="0 0 32 32" class="h-5 w-5 fill-current" aria-hidden="true"><path d="M16.04 3C9 3 3.3 8.7 3.3 15.73c0 2.25.6 4.45 1.72 6.38L3.2 29l7.08-1.78a12.7 12.7 0 0 0 5.76 1.4h.01c7.03 0 12.74-5.7 12.74-12.73C28.79 8.7 23.08 3 16.04 3Zm5.82 15.36c-.32-.16-1.88-.93-2.17-1.03-.29-.11-.5-.16-.72.16-.21.32-.82 1.03-1 1.24-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.59a9.62 9.62 0 0 1-1.78-2.2c-.18-.32-.02-.5.14-.65.14-.15.32-.37.48-.56.16-.18.21-.32.32-.53.1-.21.05-.4-.03-.56-.08-.16-.72-1.73-.98-2.37-.26-.62-.52-.53-.72-.54h-.61c-.21 0-.56.08-.85.4-.29.32-1.11 1.09-1.11 2.65 0 1.57 1.14 3.08 1.3 3.3.16.2 2.24 3.43 5.43 4.81.76.33 1.35.52 1.81.67.76.24 1.46.2 2 .12.62-.09 1.88-.77 2.15-1.51.26-.74.26-1.38.18-1.51-.08-.13-.29-.21-.61-.37Z"/></svg>WhatsApp</a>
            @endif
            <a href="{{ route('quote') }}" class="m-1.5 flex flex-col items-center justify-center gap-0.5 rounded-xl bg-accent-500 py-1.5 text-[11px] font-bold text-white shadow-glow"><x-icon name="calculator" class="h-5 w-5" />Cotizar</a>
        </div>
    </nav>

    @stack('scripts')
</body>
</html>
