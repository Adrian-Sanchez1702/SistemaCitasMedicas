<?php

namespace Database\Seeders;

use App\Models\Especialidad;
use Illuminate\Database\Seeder;

class EspecialidadSeeder extends Seeder
{
    public function run(): void
    {
        Especialidad::create([
            'nombre_especialidad' => 'Medicina general',
            'descripcion' => 'Atención médica general',
        ]);

        Especialidad::create([
            'nombre_especialidad' => 'Medicina pediatra',
            'descripcion' => 'Atención pediátrica',
        ]);
    }
}
