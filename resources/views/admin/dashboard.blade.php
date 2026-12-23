@extends('layouts.admin')

@section('title', 'Inicio')

@section('content')
<div class="relative mb-8 overflow-hidden rounded-3xl bg-gradient-to-br from-brand-700 to-brand-950 p-6 text-white sm:p-8">
    <div class="absolute inset-0 bg-grid opacity-40"></div>
    <div class="absolute -right-10 -top-20 h-64 w-64 rounded-full bg-accent-500/30 blur-3xl"></div>
    <div class="relative flex flex-col justify-between gap-6 md:flex-row md:items-center">
        <div>
            <p class="text-sm text-brand-100">{{ now()->locale('es')->translatedFormat('l, d \d\e F') }}</p>
            <h1 class="mt-1 font-display text-3xl font-extrabold text-white">Hola, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }} 👋</h1>
            <p class="mt-2 text-brand-100">Este es el resumen de tu sitio web.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.quotes.index') }}" class="admin-btn-accent"><x-icon name="calculator" class="h-4 w-4" />Ver cotizaciones</a>
            <a href="{{ route('home') }}" target="_blank" class="admin-btn border border-white/20 bg-white/10 text-white hover:bg-white/20"><x-icon name="external" class="h-4 w-4" />Ver web</a>
        </div>
    </div>
</div>

@php $lockConfigured = $lock['user'] && $lock['password']; @endphp
<a href="{{ route('admin.security.edit') }}" class="mb-6 flex flex-col gap-4 rounded-2xl border p-5 transition hover:shadow-md sm:flex-row sm:items-center {{ $lock['enabled'] ? 'border-green-200 bg-green-50' : 'border-slate-200 bg-white' }}">
    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl {{ $lock['enabled'] ? 'bg-green-600' : 'bg-slate-200 text-slate-500' }} text-white"><x-icon name="shield" class="h-6 w-6 {{ $lock['enabled'] ? '' : 'text-slate-500' }}" /></span>
    <div class="flex-1">
        <p class="font-display font-bold text-ink">Modo protegido: {{ $lock['enabled'] ? 'ACTIVADO' : 'desactivado' }}</p>
        <p class="text-sm text-slate-500">{{ $lock['enabled'] ? 'La web y el panel piden usuario y clave en el navegador.' : ($lockConfigured ? 'La web es pública. Puedes activarlo en un clic.' : 'Protege toda la web con un usuario y clave del navegador.') }}</p>
    </div>
    <span class="admin-btn-light">{{ $lock['enabled'] ? 'Administrar' : ($lockConfigured ? 'Activar' : 'Configurar') }}</span>
</a>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach([
        ['Cotizaciones nuevas', $stats['quotes_new'], 'calculator', 'bg-accent-50 text-accent-600', route('admin.quotes.index', ['estado' => 'nuevo'])],
        ['Cotizaciones del mes', $stats['quotes_month'], 'trending', 'bg-brand-50 text-brand-700', route('admin.quotes.index')],
        ['Mensajes sin leer', $stats['messages_unread'], 'inbox', 'bg-purple-50 text-purple-600', route('admin.messages.index')],
        ['Servicios / Unidades', $stats['services'] . ' / ' . $stats['fleet'], 'truck', 'bg-emerald-50 text-emerald-600', route('admin.services.index')],
    ] as [$label, $value, $icon, $color, $url])
        <a href="{{ $url }}" class="admin-card group flex items-center gap-4 p-5 transition hover:-translate-y-0.5 hover:shadow-md">
            <span class="grid h-12 w-12 place-items-center rounded-2xl {{ $color }}"><x-icon :name="$icon" class="h-6 w-6" /></span>
            <div>
                <p class="font-display text-2xl font-extrabold text-ink">{{ $value }}</p>
                <p class="text-sm text-slate-500">{{ $label }}</p>
            </div>
        </a>
    @endforeach
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <div class="admin-card min-w-0 p-5 sm:p-6 xl:col-span-2">
        <div class="mb-6 flex items-center justify-between">
            <h2 class="font-display text-base font-bold sm:text-lg">Cotizaciones · últimos 14 días</h2>
        </div>
        @php $max = max(1, $chart->max('value')); @endphp
        <div class="flex h-48 items-end gap-1 sm:gap-2">
            @foreach($chart as $bar)
                <div class="group flex min-w-0 flex-1 flex-col items-center gap-2">
                    <span class="text-xs font-bold text-slate-500 opacity-0 transition group-hover:opacity-100">{{ $bar['value'] }}</span>
                    <div class="w-full rounded-t-lg bg-gradient-to-t from-brand-700 to-brand-400 transition-all group-hover:from-accent-600 group-hover:to-accent-400" style="height: {{ max(4, $bar['value'] / $max * 150) }}px"></div>
                    <span class="text-[10px] text-slate-400 {{ $loop->index % 2 ? 'invisible sm:visible' : '' }}">{{ $bar['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="admin-card p-6">
        <h2 class="mb-4 font-display text-lg font-bold">Accesos rápidos</h2>
        <div class="grid grid-cols-2 gap-3">
            @foreach([
                ['admin.banners.index', 'layout', 'Portadas'],
                ['admin.gallery.index', 'image', 'Galería'],
                ['admin.sections.index', 'layers', 'Secciones'],
                ['admin.services.create', 'plus', 'Nuevo servicio'],
                ['admin.fleet.create', 'truck', 'Nueva unidad'],
                ['admin.settings.edit', 'settings', 'Configuración'],
                ['admin.security.edit', 'shield', 'Modo protegido'],
            ] as [$route, $icon, $label])
                <a href="{{ route($route) }}" class="flex flex-col items-center gap-2 rounded-2xl border border-slate-200 p-4 text-center text-sm font-semibold text-slate-600 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700">
                    <x-icon :name="$icon" class="h-6 w-6" />{{ $label }}
                </a>
            @endforeach
        </div>
    </div>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-2">
    <div class="admin-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h2 class="font-display text-lg font-bold">Últimas cotizaciones</h2>
            <a href="{{ route('admin.quotes.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">Ver todas</a>
        </div>
        <ul class="divide-y divide-slate-100">
            @forelse($latestQuotes as $quote)
                <li>
                    <a href="{{ route('admin.quotes.show', $quote) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-slate-50">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-brand-50 font-bold text-brand-700">{{ mb_strtoupper(mb_substr($quote->name, 0, 1)) }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-semibold text-ink">{{ $quote->name }} @if($quote->company)<span class="font-normal text-slate-400">· {{ $quote->company }}</span>@endif</p>
                            <p class="truncate text-sm text-slate-500">{{ $quote->origin }} → {{ $quote->destination }}</p>
                        </div>
                        @include('admin.quotes.status', ['status' => $quote->status])
                    </a>
                </li>
            @empty
                <li class="px-6 py-10 text-center text-sm text-slate-400">Aún no hay solicitudes de cotización.</li>
            @endforelse
        </ul>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h2 class="font-display text-lg font-bold">Últimos mensajes</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">Ver todos</a>
        </div>
        <ul class="divide-y divide-slate-100">
            @forelse($latestMessages as $message)
                <li>
                    <a href="{{ route('admin.messages.show', $message) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-slate-50">
                        <span class="relative grid h-10 w-10 shrink-0 place-items-center rounded-full bg-purple-50 font-bold text-purple-600">
                            {{ mb_strtoupper(mb_substr($message->name, 0, 1)) }}
                            @unless($message->is_read)<span class="absolute -right-0.5 -top-0.5 h-3 w-3 rounded-full border-2 border-white bg-accent-500"></span>@endunless
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-semibold text-ink">{{ $message->name }}</p>
                            <p class="truncate text-sm text-slate-500">{{ $message->subject ?: \Illuminate\Support\Str::limit($message->message, 60) }}</p>
                        </div>
                        <span class="shrink-0 text-xs text-slate-400">{{ $message->created_at->diffForHumans() }}</span>
                    </a>
                </li>
            @empty
                <li class="px-6 py-10 text-center text-sm text-slate-400">Aún no hay mensajes.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
