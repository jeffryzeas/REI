<?php

namespace Database\Seeders;

use App\Models\PerfilNegocio;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== Administrador por defecto =====
        // Si no existe, lo crea. Cambiá la contraseña luego desde "Usuarios".
        User::firstOrCreate(
            ['username' => 'jeffryzeas'],
            [
                'name'     => 'Jeffry Zeas',
                'email'    => 'jeffry@rei.cr',
                'password' => Hash::make('123456'),
                'role'     => 'admin',
                'activo'   => true,
            ]
        );

        // ===== Perfil del negocio por defecto =====
        PerfilNegocio::firstOrCreate([], [
            'nombre'           => 'RECICLAJE DE ENVASES INDUSTRIALES',
            'id_pyme'          => '32442',
            'direccion'        => 'Cartago, Costa Rica',
            'frase_pdf'        => 'Garantizamos trazabilidad en todos nuestros procesos así protegemos la salud y el ambiente',
            'color_primario'   => '#0B3C74',
            'color_secundario' => '#c9971f',
        ]);
    }
}
