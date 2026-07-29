<?php

namespace Database\Seeders;

use App\Models\Especialidad;
use App\Models\HistorialClinico;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolSeeder::class);
        $this->call(EspecialidadSeeder::class);

        $rolAdmin = Rol::where('nombre', 'Administrador')->first();
        $rolMedico = Rol::where('nombre', 'Medico')->first();
        $rolPaciente = Rol::where('nombre', 'Paciente')->first();

        $admin = User::create([
            'id_rol' => $rolAdmin->id_rol,
            'nombre' => 'Admin',
            'apellido_paterno' => 'Sistema',
            'apellido_materno' => null,
            'email' => 'admin@sistema.com',
            'telefono' => '5550000001',
            'password' => Hash::make('password'),
            'estado' => true,
        ]);

        $medicoUser1 = User::create([
            'id_rol' => $rolMedico->id_rol,
            'nombre' => 'Lucía',
            'apellido_paterno' => 'Ramos',
            'apellido_materno' => null,
            'email' => 'lucia.ramos@sistema.com',
            'telefono' => '5550000002',
            'password' => Hash::make('password'),
            'estado' => true,
        ]);

        $medicoUser2 = User::create([
            'id_rol' => $rolMedico->id_rol,
            'nombre' => 'Daniela',
            'apellido_paterno' => 'Grande',
            'apellido_materno' => null,
            'email' => 'daniela.grande@sistema.com',
            'telefono' => '5550000003',
            'password' => Hash::make('password'),
            'estado' => true,
        ]);

        $espGeneral = Especialidad::where('nombre_especialidad', 'Medicina general')->first();
        $espPediatria = Especialidad::where('nombre_especialidad', 'Medicina pediatra')->first();

        Medico::create([
            'id_usuario' => $medicoUser1->id_usuario,
            'id_especialidad' => $espGeneral->id_especialidad,
            'cedula_profesional' => 'MED001',
        ]);

        Medico::create([
            'id_usuario' => $medicoUser2->id_usuario,
            'id_especialidad' => $espPediatria->id_especialidad,
            'cedula_profesional' => 'MED002',
        ]);

        $pacienteUser = User::create([
            'id_rol' => $rolPaciente->id_rol,
            'nombre' => 'Ana',
            'apellido_paterno' => 'García',
            'apellido_materno' => 'López',
            'email' => 'anita@gmail.com',
            'telefono' => '5550000004',
            'password' => Hash::make('password'),
            'estado' => true,
        ]);

        $paciente = Paciente::create([
            'id_usuario' => $pacienteUser->id_usuario,
            'fecha_nacimiento' => '1998-01-15',
            'sexo' => 'Femenino',
        ]);

        HistorialClinico::create(['id_paciente' => $paciente->id_paciente]);

        $this->call(CitaSeeder::class);
    }
}
