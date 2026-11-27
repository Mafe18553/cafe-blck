<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::insert([
            [
                'nombre' => 'administrador',
                'descripcion' => 'Control total del sistema'
            ],
            [
                'nombre' => 'cajero',
                'descripcion' => 'Gestión de pagos y cuentas'
            ],
            [
                'nombre' => 'mesero',
                'descripcion' => 'Gestión de mesas y pedidos'
            ],
        ]);
    }
}