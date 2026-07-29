<?php

namespace App\Services;

use App\Models\CitaMedica;
use App\Models\Medico;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class CitaService
{
    public function validarAgendamiento(int $idMedico, string $fecha, string $hora): void
    {
        $fechaCarbon = Carbon::parse($fecha);

        if ($fechaCarbon->isPast() && ! $fechaCarbon->isToday()) {
            throw ValidationException::withMessages([
                'fecha_cita' => 'La fecha seleccionada no es válida.',
            ]);
        }

        if (! in_array($hora, Medico::horariosDisponibles())) {
            throw ValidationException::withMessages([
                'hora_cita' => 'El horario seleccionado no está disponible.',
            ]);
        }

        $ocupado = CitaMedica::where('id_medico', $idMedico)
            ->where('fecha_cita', $fecha)
            ->where('hora_cita', $hora)
            ->whereNotIn('estado_cita', ['cancelada'])
            ->exists();

        if ($ocupado) {
            throw ValidationException::withMessages([
                'hora_cita' => 'El horario ya no está disponible.',
            ]);
        }
    }

    public function horariosOcupados(int $idMedico, string $fecha): array
    {
        return CitaMedica::where('id_medico', $idMedico)
            ->where('fecha_cita', $fecha)
            ->whereNotIn('estado_cita', ['cancelada'])
            ->pluck('hora_cita')
            ->map(fn ($h) => Carbon::parse($h)->format('H:i'))
            ->toArray();
    }

    public function fechasConCitas(int $idMedico, int $mes, int $anio): array
    {
        return CitaMedica::where('id_medico', $idMedico)
            ->whereYear('fecha_cita', $anio)
            ->whereMonth('fecha_cita', $mes)
            ->whereNotIn('estado_cita', ['cancelada'])
            ->pluck('fecha_cita')
            ->map(fn ($f) => Carbon::parse($f)->day)
            ->unique()
            ->values()
            ->toArray();
    }
}
