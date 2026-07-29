<?php

namespace Database\Seeders;

use App\Models\CitaMedica;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\RegistroClinico;
use App\Models\HistorialClinico;
use Illuminate\Database\Seeder;

class CitaSeeder extends Seeder
{
    public function run(): void
    {
        $paciente = Paciente::first();
        $medico1 = Medico::first();
        $medico2 = Medico::skip(1)->first();
        $historial = HistorialClinico::first();

        CitaMedica::create([
            'id_paciente' => $paciente->id_paciente,
            'id_medico' => $medico1->id_medico,
            'fecha_cita' => now()->toDateString(),
            'hora_cita' => '09:00',
            'motivo_consulta' => 'Dolor de cabeza frecuentemente',
            'estado_cita' => 'confirmada',
        ]);

        CitaMedica::create([
            'id_paciente' => $paciente->id_paciente,
            'id_medico' => $medico1->id_medico,
            'fecha_cita' => now()->addDays(3)->toDateString(),
            'hora_cita' => '10:00',
            'motivo_consulta' => 'Control general',
            'estado_cita' => 'pendiente',
        ]);

        CitaMedica::create([
            'id_paciente' => $paciente->id_paciente,
            'id_medico' => $medico2->id_medico,
            'fecha_cita' => now()->subDays(10)->toDateString(),
            'hora_cita' => '11:00',
            'motivo_consulta' => 'Consulta de seguimiento',
            'estado_cita' => 'completada',
        ]);

        RegistroClinico::create([
            'id_historial' => $historial->id_historial,
            'id_medico' => $medico1->id_medico,
            'peso' => 62,
            'estatura' => 163,
            'temperatura' => 36.5,
            'presion_arterial' => '120/80',
            'motivo_consulta' => 'Dolor de cabeza frecuente durante los últimos 5 días...',
            'tratamiento' => 'Paracetamol 500mg c/8hrs por 5 días...',
            'fecha' => now()->subDays(5)->toDateString(),
        ]);
    }
}
