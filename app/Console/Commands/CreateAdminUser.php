<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class CreateAdminUser extends Command
{
    protected $signature = 'yachaykuna:create-admin {email=admin@yachaykuna.test} {--name=}';

    protected $description = 'Crea una cuenta administradora con una contraseña temporal generada al azar.';

    public function handle(): int
    {
        $email = strtolower((string) $this->argument('email'));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->components->error('Indica un correo electrónico válido.');
            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->components->error("Ya existe una cuenta con el correo {$email}. No se modificó.");
            return self::FAILURE;
        }

        $password = Str::password(32, true, true, false);
        $admin = User::create([
            'name' => $this->option('name') ?: 'Administración Yachaykuna',
            'email' => $email,
            'password' => $password,
            'role' => 'admin',
            'is_verified' => true,
        ]);

        $this->components->info('Cuenta administradora creada. Guarda la contraseña temporal ahora; no se volverá a mostrar.');
        $this->line("Correo: {$admin->email}");
        $this->line("Contraseña temporal: {$password}");
        $this->line('Acceso: /login → después del ingreso se abrirá /admin.');

        return self::SUCCESS;
    }
}
