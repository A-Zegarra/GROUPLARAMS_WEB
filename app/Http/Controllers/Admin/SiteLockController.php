<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class SiteLockController extends Controller
{
    public function edit()
    {
        $lock = Site::lock();
        $configured = $lock['user'] && $lock['password'];

        return view('admin.security.edit', [
            'enabled' => $lock['enabled'],
            'configured' => $configured,
            'lockUser' => $lock['user'],
        ]);
    }

    public function update(Request $request)
    {
        $lock = Site::lock();
        $configured = $lock['user'] && $lock['password'];

        // Primera configuración: se define usuario y clave (solo una vez desde el panel).
        if (!$configured) {
            $validated = $request->validate([
                'lock_user' => ['required', 'string', 'min:3', 'max:60', 'regex:/^[^:\s]+$/'],
                'lock_password' => ['required', 'string', 'min:8', 'max:100', 'confirmed'],
            ], [
                'lock_user.regex' => 'El usuario no puede tener espacios ni el carácter ":".',
            ], [
                'lock_user' => 'usuario de acceso',
                'lock_password' => 'clave de acceso',
            ]);

            Site::saveLock([
                'user' => $validated['lock_user'],
                'password' => Hash::make($validated['lock_password']),
                'enabled' => $request->boolean('enable_now') ? '1' : '0',
            ]);

            return redirect()->route('admin.security.edit')->with('success', $request->boolean('enable_now')
                ? 'Modo protegido configurado y ACTIVADO. El navegador te pedirá el usuario y la clave.'
                : 'Modo protegido configurado. Puedes activarlo cuando quieras.');
        }

        // Ya configurado: activar o desactivar pidiendo la clave actual.
        $key = 'site-lock-admin:' . $request->user()->id;

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['current_password' => 'Demasiados intentos. Espera ' . RateLimiter::availableIn($key) . ' segundos.']);
        }

        $request->validate(['current_password' => ['required', 'string']], [], ['current_password' => 'clave de acceso actual']);

        if (!Hash::check($request->input('current_password'), $lock['password'])) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages(['current_password' => 'La clave de acceso no es correcta.']);
        }

        RateLimiter::clear($key);
        $enable = $request->input('action') === 'enable';
        Site::saveLock(['enabled' => $enable ? '1' : '0']);

        return redirect()->route('admin.security.edit')->with('success', $enable
            ? 'Modo protegido ACTIVADO. Desde ahora toda la web pide usuario y clave.'
            : 'Modo protegido desactivado. La web vuelve a ser pública.');
    }
}
