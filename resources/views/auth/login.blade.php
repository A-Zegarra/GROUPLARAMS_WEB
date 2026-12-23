<x-guest-layout>
    <h1 class="font-display text-2xl font-extrabold">Panel de administración</h1>
    <p class="mt-1 text-sm text-slate-500">Ingresa con tu cuenta para gestionar la web.</p>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
        @csrf
        <div>
            <label for="email" class="admin-label">Correo</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="admin-input">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div x-data="{ show: false }">
            <label for="password" class="admin-label">Contraseña</label>
            <div class="relative">
                <input id="password" :type="show ? 'text' : 'password'" type="password" name="password" required autocomplete="current-password" class="admin-input pr-11">
                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 grid w-11 place-items-center text-slate-400 hover:text-slate-600" aria-label="Mostrar u ocultar contraseña"><x-icon name="eye" class="h-4 w-4" /></button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-brand-700 focus:ring-brand-200"> Recordarme
            </label>
            @if (Route::has('password.request'))
                <a class="text-sm font-semibold text-brand-700 hover:underline" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
            @endif
        </div>
        <button type="submit" class="admin-btn-primary w-full !py-3">Ingresar</button>
    </form>
</x-guest-layout>
