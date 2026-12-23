@php
    use App\Support\Site;
    $logo = Site::logo();
    $nav = [
        ['Principal', [
            ['dashboard', 'dashboard', 'Inicio', 'home', null],
            ['admin.quotes.index', 'admin.quotes.*', 'Cotizaciones', 'calculator', $adminCounts['quotes'] ?? 0],
            ['admin.messages.index', 'admin.messages.*', 'Mensajes', 'inbox', $adminCounts['messages'] ?? 0],
        ]],
        ['Contenido', [
            ['admin.banners.index', 'admin.banners.*', 'Portadas', 'layout', null],
            ['admin.sections.index', 'admin.sections.*', 'Secciones', 'layers', null],
            ['admin.gallery.index', 'admin.gallery.*', 'Galería', 'image', null],
            ['admin.services.index', 'admin.services.*', 'Servicios', 'route', null],
            ['admin.fleet.index', 'admin.fleet.*', 'Flota', 'truck', null],
        ]],
        ['Ajustes', [
            ['admin.settings.edit', 'admin.settings.*', 'Configuración', 'settings', null],
            ['admin.security.edit', 'admin.security.*', 'Modo protegido', 'shield', null],
        ]],
    ];
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <meta name="nav-layout" content="admin">
    <title>@hasSection('title')@yield('title') · @endif Panel · {{ $site['site_name'] }}</title>
    @if($logo)<link rel="icon" href="{{ $logo }}">@endif
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|sora:600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100/70 text-slate-700" x-data="{ sidebar: false }" @nav-load.document="sidebar = false">
<div class="min-h-screen lg:grid lg:grid-cols-[272px_1fr]">

    {{-- Barra lateral --}}
    <div x-cloak x-show="sidebar" x-transition.opacity class="fixed inset-0 z-40 bg-ink/50 backdrop-blur-sm lg:hidden" @click="sidebar = false"></div>
    <aside class="fixed inset-y-0 left-0 z-50 flex w-[272px] -translate-x-full flex-col bg-ink text-slate-300 transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
           :class="sidebar && '!translate-x-0'">
        <div class="flex h-20 items-center gap-3 border-b border-white/5 px-6">
            @if($logo)
                <span class="grid h-11 w-11 place-items-center overflow-hidden rounded-xl bg-white p-1"><img src="{{ $logo }}" alt="" class="h-full w-full object-contain"></span>
            @else
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-brand-700 font-display font-extrabold text-white">LR</span>
            @endif
            <div class="leading-tight">
                <p class="font-display text-sm font-bold text-white">{{ $site['site_name'] }}</p>
                <p class="text-xs text-slate-500">Panel de administración</p>
            </div>
        </div>

        <nav class="flex-1 space-y-6 overflow-y-auto px-4 py-6" data-nav-part="sidebar">
            @foreach($nav as [$group, $items])
                <div>
                    <p class="mb-2 px-3 text-[11px] font-bold uppercase tracking-widest text-slate-500">{{ $group }}</p>
                    <ul class="space-y-1">
                        @foreach($items as [$route, $match, $label, $icon, $count])
                            @php $active = request()->routeIs($match); @endphp
                            <li>
                                <a href="{{ route($route) }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $active ? 'bg-brand-700 text-white shadow-lg shadow-brand-900/40' : 'hover:bg-white/5 hover:text-white' }}">
                                    <x-icon :name="$icon" class="h-5 w-5 {{ $active ? 'text-accent-400' : 'text-slate-500 group-hover:text-accent-400' }}" />
                                    <span class="flex-1">{{ $label }}</span>
                                    @if($count)
                                        <span class="rounded-full bg-accent-500 px-2 py-0.5 text-[11px] font-bold text-white">{{ $count }}</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            <div class="rounded-2xl border border-dashed border-white/10 p-4">
                <p class="flex items-center gap-2 text-sm font-semibold text-white"><x-icon name="chat" class="h-4 w-4 text-accent-400" />Chat en vivo</p>
                <p class="mt-1 text-xs text-slate-500">Módulo preparado para una próxima etapa.</p>
            </div>
        </nav>

        <div class="border-t border-white/5 p-4">
            <a href="{{ route('home') }}" target="_blank" class="mb-2 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold hover:bg-white/5 hover:text-white">
                <x-icon name="external" class="h-5 w-5 text-slate-500" /> Ver sitio web
            </a>
            <div class="flex items-center gap-3 rounded-xl bg-white/5 p-3">
                <span class="grid h-9 w-9 place-items-center rounded-full bg-accent-500 font-bold text-white">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <div class="min-w-0 flex-1 leading-tight">
                    <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="grid h-9 w-9 place-items-center rounded-lg text-slate-400 hover:bg-white/10 hover:text-white" title="Cerrar sesión" aria-label="Cerrar sesión"><x-icon name="logout" class="h-4 w-4" /></button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Contenido --}}
    <div class="min-w-0">
        <header data-nav-part="topbar" class="sticky top-0 z-30 flex h-16 items-center gap-4 border-b border-slate-200 bg-white/80 px-4 backdrop-blur-xl sm:px-8">
            <button type="button" class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 lg:hidden" @click="sidebar = true" aria-label="Abrir menú"><x-icon name="menu" /></button>
            <div class="min-w-0 flex-1">
                <p class="truncate font-display text-lg font-bold text-ink">@yield('title', 'Panel')</p>
            </div>
            <a href="{{ route('admin.quotes.index', ['estado' => 'nuevo']) }}" class="relative grid h-10 w-10 place-items-center rounded-xl border border-slate-200 text-slate-500 hover:text-brand-700" title="Cotizaciones nuevas">
                <x-icon name="calculator" class="h-5 w-5" />
                @if($adminCounts['quotes'] ?? 0)<span class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-accent-500 px-1 text-[10px] font-bold text-white">{{ $adminCounts['quotes'] }}</span>@endif
            </a>
            <a href="{{ route('admin.messages.index') }}" class="relative grid h-10 w-10 place-items-center rounded-xl border border-slate-200 text-slate-500 hover:text-brand-700" title="Mensajes sin leer">
                <x-icon name="inbox" class="h-5 w-5" />
                @if($adminCounts['messages'] ?? 0)<span class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-accent-500 px-1 text-[10px] font-bold text-white">{{ $adminCounts['messages'] }}</span>@endif
            </a>
        </header>

        <main class="mx-auto max-w-7xl p-4 sm:p-8" data-nav-part="main">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition class="mb-6 flex items-center gap-3 rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-700">
                    <x-icon name="check-circle" class="h-5 w-5 shrink-0" /> <span class="flex-1">{{ session('success') }}</span>
                    <button type="button" @click="show = false" aria-label="Cerrar"><x-icon name="x" class="h-4 w-4" /></button>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <p class="mb-1 font-bold">Corrige estos campos:</p>
                    <ul class="list-inside list-disc">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
