<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;

class RolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Rol::create([
            'nombre' => 'Administrador',
            'descripcion' => 'Acceso total al sistema'
        ]);

        Rol::create([
            'nombre' => 'Medico',
            'descripcion' => 'Personal médico'
        ]);

        Rol::create([
            'nombre' => 'Paciente',
            'descripcion' => 'Usuario del sistema'
        ]);
    }
}
