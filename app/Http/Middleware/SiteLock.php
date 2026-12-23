<?php

namespace App\Http\Middleware;

use App\Support\Site;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

/**
 * Modo protegido: cuando está activo, toda la web (incluido el panel) pide
 * usuario y clave en una ventana del navegador antes de mostrar cualquier página.
 */
class SiteLock
{
    public const COOKIE = 'site_access';

    public function handle(Request $request, Closure $next): Response
    {
        $lock = Site::lock();

        if (!$lock['enabled'] || !$lock['user'] || !$lock['password']) {
            return $next($request);
        }

        // Huella de la clave actual: si la clave cambia, el acceso anterior deja de servir.
        $fingerprint = hash_hmac('sha256', $lock['user'] . '|' . $lock['password'], (string) config('app.key'));

        // Ya ingresó antes en esta sesión del navegador: no se vuelve a verificar (más rápido).
        if (hash_equals($fingerprint, (string) $request->cookie(self::COOKIE))) {
            return $next($request);
        }

        $limiterKey = 'site-lock:' . $request->ip();

        if (RateLimiter::tooManyAttempts($limiterKey, 10)) {
            return response()
                ->view('errors.site-locked', ['retry' => RateLimiter::availableIn($limiterKey)], 429)
                ->header('Retry-After', (string) RateLimiter::availableIn($limiterKey));
        }

        $user = $request->getUser();
        $password = $request->getPassword();

        if ($user !== null && hash_equals((string) $lock['user'], $user) && Hash::check((string) $password, $lock['password'])) {
            RateLimiter::clear($limiterKey);

            $response = $next($request);
            $response->headers->setCookie(cookie(self::COOKIE, $fingerprint, 0, null, null, $request->isSecure(), true, false, 'lax'));

            return $response;
        }

        if ($user !== null) {
            RateLimiter::hit($limiterKey, 60);
        }

        return response()
            ->view('errors.site-locked', ['retry' => null], 401)
            ->header('WWW-Authenticate', 'Basic realm="' . addslashes(Site::get('site_name', 'Sitio')) . ' - acceso restringido", charset="UTF-8"');
    }
}
