<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Acceso restringido</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; background: #0a1628; color: #cbd5e1; padding: 24px; }
        .box { max-width: 420px; text-align: center; }
        .icon { width: 64px; height: 64px; margin: 0 auto 20px; border-radius: 18px; display: grid; place-items: center; background: #fc7c01; color: #fff; }
        h1 { color: #fff; font-size: 24px; margin: 0 0 10px; }
        p { line-height: 1.6; margin: 0 0 18px; }
        a { display: inline-block; background: #0044a5; color: #fff; padding: 12px 22px; border-radius: 999px; text-decoration: none; font-weight: 700; }
    </style>
</head>
<body>
    <div class="box">
        <div class="icon"><svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></div>
        <h1>Acceso restringido</h1>
        @if($retry)
            <p>Demasiados intentos fallidos. Vuelve a intentarlo en {{ $retry }} segundos.</p>
        @else
            <p>Este sitio está protegido temporalmente. Necesitas el usuario y la clave de acceso para ingresar.</p>
            <a href="{{ url()->current() }}">Intentar de nuevo</a>
        @endif
    </div>
</body>
</html>
