<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use App\Models\HistorialClinico;
use App\Models\Paciente;
use App\Models\RegistroClinico;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistorialController extends Controller
{
    public function pacientes()
    {
        $medico = Auth::user()->medico;

        $pacienteIds = $medico->citas()
            ->distinct()
            ->pluck('id_paciente');

        $pacientes = Paciente::with('usuario')
            ->whereIn('id_paciente', $pacienteIds)
            ->get();

        return view('medico.pacientes', compact('pacientes'));
    }

    public function show(Paciente $paciente)
    {
        $historial = HistorialClinico::firstOrCreate([
            'id_paciente' => $paciente->id_paciente,
        ]);

        $ultimoRegistro = $historial->registros()->first();

        $totalConsultas = $historial->registros()->count();

        return view('medico.historial', compact('paciente', 'historial', 'ultimoRegistro', 'totalConsultas'));
    }

    public function store(Request $request, Paciente $paciente)
    {
        $request->validate([
            'peso' => 'nullable|numeric',
            'estatura' => 'nullable|numeric',
            'temperatura' => 'nullable|numeric',
            'presion_arterial' => 'nullable|string|max:20',
            'motivo_consulta' => 'nullable|string',
            'tratamiento' => 'nullable|string',
            'diagnostico' => 'nullable|string',
            'medicamentos' => 'nullable|string',
            'observaciones' => 'nullable|string',
        ]);

        $historial = HistorialClinico::firstOrCreate([
            'id_paciente' => $paciente->id_paciente,
        ]);

        $medico = Auth::user()->medico;

        RegistroClinico::create([
            'id_historial' => $historial->id_historial,
            'id_medico' => $medico->id_medico,
            'peso' => $request->peso,
            'estatura' => $request->estatura,
            'temperatura' => $request->temperatura,
            'presion_arterial' => $request->presion_arterial,
            'motivo_consulta' => $request->motivo_consulta,
            'diagnostico' => $request->diagnostico,
            'tratamiento' => $request->tratamiento,
            'medicamentos' => $request->medicamentos,
            'observaciones' => $request->observaciones,
            'fecha' => now()->toDateString(),
        ]);

        AuditoriaService::registrar(
            'Registrar historial',
            'registros_clinicos',
            Auth::user()->nombreCompleto().' registró historial de '.$paciente->nombreCompleto()
        );

        return redirect()
            ->route('medico.pacientes.historial', $paciente)
            ->with('success', 'Consulta guardada correctamente.');
    }
}
