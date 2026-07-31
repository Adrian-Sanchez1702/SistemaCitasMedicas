<?php

namespace App\Http\Controllers\Paciente;

use App\Http\Controllers\Controller;
use App\Models\CitaMedica;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $paciente = $user->paciente;

        if (! $paciente) {
            $paciente = \App\Models\Paciente::create([
                'id_usuario' => $user->id_usuario,
            ]);

            \App\Models\HistorialClinico::firstOrCreate([
                'id_paciente' => $paciente->id_paciente,
            ]);
        }

        $proximas = CitaMedica::with(['medico.usuario', 'medico.especialidad'])
            ->where('id_paciente', $paciente->id_paciente)
            ->where('fecha_cita', '>=', now()->toDateString())
            ->whereNotIn('estado_cita', ['cancelada', 'completada'])
            ->orderBy('fecha_cita')
            ->orderBy('hora_cita')
            ->get();

        $anteriores = CitaMedica::with(['medico.usuario', 'medico.especialidad'])
            ->where('id_paciente', $paciente->id_paciente)
            ->where(function ($q) {
                $q->where('fecha_cita', '<', now()->toDateString())
                    ->orWhereIn('estado_cita', ['completada', 'cancelada']);
            })
            ->orderByDesc('fecha_cita')
            ->limit(5)
            ->get();

        return view('paciente.dashboard', [
            'proximas' => $proximas,
            'anteriores' => $anteriores,
            'totalCitas' => CitaMedica::where('id_paciente', $paciente->id_paciente)->count(),
        ]);
    }
}
