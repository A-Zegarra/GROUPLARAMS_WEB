@extends('layouts.admin')

@section('title', 'Modo protegido')

@section('content')
@include('admin.partials.header', ['title' => 'Modo protegido', 'subtitle' => 'Cuando está activo, toda la web y el panel piden un usuario y una clave en una ventana del navegador.'])

<div class="grid gap-6 lg:grid-cols-[1fr_360px]">
    <div class="admin-card overflow-hidden">
        <div class="flex items-center gap-4 border-b border-slate-100 p-6 {{ $enabled ? 'bg-green-50' : 'bg-slate-50' }}">
            <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl {{ $enabled ? 'bg-green-600' : 'bg-slate-400' }} text-white"><x-icon name="shield" class="h-7 w-7" /></span>
            <div>
                <p class="font-display text-xl font-bold text-ink">{{ $enabled ? 'Activado' : ($configured ? 'Configurado, pero desactivado' : 'Sin configurar') }}</p>
                <p class="text-sm text-slate-500">
                    @if($enabled) Nadie puede ver la web sin el usuario y la clave de acceso.
                    @elseif($configured) La web es pública. Actívalo cuando lo necesites.
                    @else Define el usuario y la clave de acceso. Solo se hace una vez.
                    @endif
                </p>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            @if(!$configured)
                <form action="{{ route('admin.security.update') }}" method="POST" class="space-y-5" x-data="{ show: false }">
                    @csrf @method('PUT')
                    <div>
                        <label class="admin-label" for="lock_user">Usuario de acceso</label>
                        <input id="lock_user" name="lock_user" value="{{ old('lock_user') }}" required autocomplete="off" class="admin-input" placeholder="Ej. larams">
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="admin-label" for="lock_password">Clave de acceso</label>
                            <input id="lock_password" :type="show ? 'text' : 'password'" type="password" name="lock_password" required minlength="8" autocomplete="new-password" class="admin-input">
                        </div>
                        <div>
                            <label class="admin-label" for="lock_password_confirmation">Repite la clave</label>
                            <input id="lock_password_confirmation" :type="show ? 'text' : 'password'" type="password" name="lock_password_confirmation" required minlength="8" autocomplete="new-password" class="admin-input">
                        </div>
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-500"><input type="checkbox" x-model="show" class="rounded border-slate-300"> Mostrar clave</label>
                    <label class="flex items-start gap-3 rounded-xl border border-slate-200 p-4">
                        <input type="checkbox" name="enable_now" value="1" class="mt-0.5 rounded border-slate-300 text-brand-700">
                        <span class="text-sm"><span class="font-semibold text-ink">Activar ahora</span><br><span class="text-slate-500">Al guardar, el navegador te pedirá estos datos de inmediato.</span></span>
                    </label>
                    <div class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800">
                        <strong>Guarda esta clave en un lugar seguro.</strong> Después no se puede ver ni cambiar desde el panel. Si la olvidas, se regenera desde la consola del servidor.
                    </div>
                    <button class="admin-btn-primary"><x-icon name="shield" class="h-4 w-4" />Guardar configuración</button>
                </form>
            @else
                <dl class="mb-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl bg-slate-50 p-4"><dt class="text-xs font-semibold uppercase text-slate-400">Usuario de acceso</dt><dd class="mt-1 font-mono font-semibold text-ink">{{ $lockUser }}</dd></div>
                    <div class="rounded-xl bg-slate-50 p-4"><dt class="text-xs font-semibold uppercase text-slate-400">Clave</dt><dd class="mt-1 font-mono font-semibold text-ink">••••••••</dd></div>
                </dl>
                <form action="{{ route('admin.security.update') }}" method="POST" class="space-y-5">
                    @csrf @method('PUT')
                    <input type="hidden" name="action" value="{{ $enabled ? 'disable' : 'enable' }}">
                    <div>
                        <label class="admin-label" for="current_password">Clave de acceso actual</label>
                        <input id="current_password" type="password" name="current_password" required autocomplete="off" class="admin-input sm:max-w-sm">
                        <p class="admin-help">Para activar o desactivar se pide la clave del modo protegido.</p>
                    </div>
                    @if($enabled)
                        <button class="admin-btn-danger"><x-icon name="x" class="h-4 w-4" />Desactivar modo protegido</button>
                    @else
                        <button class="admin-btn-primary"><x-icon name="shield" class="h-4 w-4" />Activar modo protegido</button>
                    @endif
                </form>
            @endif
        </div>
    </div>

    <aside class="space-y-6">
        <div class="admin-card p-6 text-sm leading-6 text-slate-600">
            <h2 class="mb-3 font-display text-lg font-bold text-ink">¿Cómo funciona?</h2>
            <ul class="space-y-2">
                <li class="flex gap-2"><x-icon name="check" class="mt-1 h-4 w-4 shrink-0 text-accent-500" />Al entrar a cualquier página aparece la ventana de inicio de sesión del navegador.</li>
                <li class="flex gap-2"><x-icon name="check" class="mt-1 h-4 w-4 shrink-0 text-accent-500" />Sin el usuario y la clave no se ve la web ni el panel.</li>
                <li class="flex gap-2"><x-icon name="check" class="mt-1 h-4 w-4 shrink-0 text-accent-500" />Tras 10 intentos fallidos se bloquea ese equipo por un minuto.</li>
                <li class="flex gap-2"><x-icon name="check" class="mt-1 h-4 w-4 shrink-0 text-accent-500" />La clave se guarda cifrada; nadie puede leerla.</li>
            </ul>
        </div>
        <div class="admin-card p-6 text-sm">
            <h2 class="mb-2 font-display text-lg font-bold text-ink">¿Olvidaste la clave?</h2>
            <p class="text-slate-600">Ejecuta en la consola del servidor (SSH) o en tu PC:</p>
            <pre class="mt-3 overflow-x-auto rounded-xl bg-ink p-3 text-xs text-green-300">php artisan site:lock-reset</pre>
            <p class="mt-3 text-slate-600">Para quitar la protección sin cambiar la clave:</p>
            <pre class="mt-2 overflow-x-auto rounded-xl bg-ink p-3 text-xs text-green-300">php artisan site:lock-off</pre>
        </div>
    </aside>
</div>
@endsection
