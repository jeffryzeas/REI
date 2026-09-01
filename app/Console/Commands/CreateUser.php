<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateUser extends Command
{
    protected $signature = 'rei:user';
    protected $description = 'Crear un usuario del sistema REI';

    public function handle()
    {
        $name     = $this->ask('Nombre');
        $email    = $this->ask('Correo');
        $password = $this->secret('Contraseña');

        User::create([
            'name'     => $name,
            'email'    => $email,
            'password' => Hash::make($password),
        ]);

        $this->info("✔ Usuario {$email} creado correctamente.");
    }
}
