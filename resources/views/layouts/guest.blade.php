@php $logo = \App\Support\Site::logo(); @endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <meta name="nav-layout" content="guest">
    <title>Acceso · {{ $site['site_name'] }}</title>
    @if($logo)<link rel="icon" href="{{ $logo }}">@endif
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|sora:600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ink">
    <div class="relative isolate grid min-h-screen place-items-center overflow-hidden p-5">
        <div class="absolute inset-0 -z-10 bg-grid opacity-50"></div>
        <div class="absolute -left-32 -top-32 -z-10 h-96 w-96 rounded-full bg-brand-700/50 blur-3xl"></div>
        <div class="absolute -bottom-32 -right-32 -z-10 h-96 w-96 rounded-full bg-accent-500/30 blur-3xl"></div>

        <div class="w-full max-w-md">
            <a href="{{ route('home') }}" class="mb-8 flex flex-col items-center gap-3">
                @if($logo)
                    <span class="rounded-2xl bg-white p-3 shadow-xl"><img src="{{ $logo }}" alt="{{ $site['site_name'] }}" class="h-16 w-auto"></span>
                @endif
                <span class="font-display text-xl font-extrabold text-white">{{ $site['site_name'] }}</span>
            </a>
            <div class="rounded-3xl bg-white p-8 shadow-2xl">
                {{ $slot }}
            </div>
            <p class="mt-6 text-center text-xs text-slate-500"><a href="{{ route('home') }}" class="hover:text-white">← Volver a la web</a></p>
        </div>
    </div>
</body>
</html>
