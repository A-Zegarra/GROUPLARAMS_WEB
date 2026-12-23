<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| Crear o restablecer un administrador:
|   php artisan admin:password
| Pide el correo y la nueva contraseña (no se muestra al escribirla).
*/
Artisan::command('admin:password {email?}', function (?string $email = null) {
    $email ??= $this->ask('Correo del administrador', 'admin@weblarams.com');
    $password = $this->secret('Nueva contraseña (mínimo 8 caracteres)');

    if (strlen((string) $password) < 8) {
        $this->error('La contraseña debe tener al menos 8 caracteres.');

        return 1;
    }

    $user = \App\Models\User::updateOrCreate(
        ['email' => $email],
        ['name' => \App\Models\User::where('email', $email)->value('name') ?? 'Administrador', 'password' => $password, 'role' => 'admin', 'is_active' => true]
    );

    $this->info("Listo. Ya puedes ingresar con {$user->email}.");
})->purpose('Crear o restablecer la contraseña de un administrador');

/*
| Modo protegido (login del navegador para toda la web).
|   php artisan site:lock-reset   -> define un usuario y una clave nuevos
|   php artisan site:lock-off     -> desactiva la protección
*/
Artisan::command('site:lock-reset', function () {
    $user = $this->ask('Nuevo usuario de acceso', \App\Support\Site::lock()['user'] ?: 'larams');

    if (!preg_match('/^[^:\s]{3,60}$/', (string) $user)) {
        $this->error('El usuario debe tener entre 3 y 60 caracteres, sin espacios ni ":".');

        return 1;
    }

    $password = $this->secret('Nueva clave de acceso (mínimo 8 caracteres)');

    if (strlen((string) $password) < 8 || $password !== $this->secret('Repite la clave')) {
        $this->error('La clave es muy corta o no coincide.');

        return 1;
    }

    $enable = $this->confirm('¿Dejar el modo protegido activado?', true);

    \App\Support\Site::saveLock([
        'user' => $user,
        'password' => \Illuminate\Support\Facades\Hash::make($password),
        'enabled' => $enable ? '1' : '0',
    ]);

    $this->info('Clave de acceso regenerada.' . ($enable ? ' El modo protegido está activado.' : ' El modo protegido está desactivado.'));
})->purpose('Regenerar el usuario y la clave del modo protegido');

Artisan::command('site:lock-off', function () {
    \App\Support\Site::saveLock(['enabled' => '0']);
    $this->info('Modo protegido desactivado. La web es pública.');
})->purpose('Desactivar el modo protegido');
