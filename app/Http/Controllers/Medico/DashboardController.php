<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use App\Models\CitaMedica;
use App\Models\Paciente;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $medico = $user->medico;

        if (! $medico) {
            $esp = \App\Models\Especialidad::first();
            $medico = \App\Models\Medico::create([
                'id_usuario' => $user->id_usuario,
                'id_especialidad' => $esp?->id_especialidad,
            ]);
        }

        $hoy = Carbon::today();

        $citasHoy = CitaMedica::with('paciente.usuario')
            ->where('id_medico', $medico->id_medico)
            ->whereDate('fecha_cita', $hoy)
            ->whereNotIn('estado_cita', ['cancelada'])
            ->orderBy('hora_cita')
            ->get();

        $inicioSemana = $hoy->copy()->startOfWeek();
        $finSemana = $hoy->copy()->endOfWeek();

        return view('medico.dashboard', [
            'citasHoy' => $citasHoy,
            'totalHoy' => $citasHoy->count(),
            'totalSemana' => CitaMedica::where('id_medico', $medico->id_medico)
                ->whereBetween('fecha_cita', [$inicioSemana, $finSemana])
                ->whereNotIn('estado_cita', ['cancelada'])
                ->count(),
            'totalPacientes' => CitaMedica::where('id_medico', $medico->id_medico)
                ->distinct('id_paciente')
                ->count('id_paciente'),
            'pendientes' => CitaMedica::where('id_medico', $medico->id_medico)
                ->whereIn('estado_cita', ['pendiente', 'en_espera'])
                ->count(),
        ]);
    }
}
