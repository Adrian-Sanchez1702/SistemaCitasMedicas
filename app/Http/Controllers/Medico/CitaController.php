<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use App\Models\CitaMedica;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CitaController extends Controller
{
    public function index(Request $request)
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

        $citas = CitaMedica::with('paciente.usuario')
            ->where('id_medico', $medico->id_medico)
            ->when($request->fecha, fn ($q, $f) => $q->whereDate('fecha_cita', $f))
            ->when($request->estado, fn ($q, $e) => $q->where('estado_cita', $e))
            ->orderByDesc('fecha_cita')
            ->orderBy('hora_cita')
            ->get();

        return view('medico.citas', compact('citas'));
    }
}
