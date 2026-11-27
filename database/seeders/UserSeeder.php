<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $rolAdministrador = Role::where(
            'nombre',
            'administrador'
        )->firstOrFail();

        User::updateOrCreate(
            ['email' => 'admin@blckco.test'],
            [
                'name' => 'Administrador BLCK',
                'password' => 'Cambiar_2026*',
                'role_id' => $rolAdministrador->id,
                'activo' => true,
            ]
        );
    }
}