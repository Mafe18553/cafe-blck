<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['nombre' => 'administrador', 'descripcion' => 'Control total del sistema'],
            ['nombre' => 'cajero', 'descripcion' => 'Gestión de pagos y cuentas'],
            ['nombre' => 'mesero', 'descripcion' => 'Gestión de mesas y pedidos'],
            ['nombre' => 'supervisor', 'descripcion' => 'Revisa reportes y cierres'],
        ];

        foreach ($roles as $rol) {
            Role::updateOrCreate(
                ['nombre' => $rol['nombre']],
                ['descripcion' => $rol['descripcion']]
            );
        }
    }
}
