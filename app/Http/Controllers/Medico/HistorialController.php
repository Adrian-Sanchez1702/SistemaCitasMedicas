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
        if (! $medico) {
            return redirect()->route('medico.dashboard')->with('error', 'No se encontró el perfil de médico asociado.');
        }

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
        $medico = Auth::user()->medico;
        if (! $medico) {
            return redirect()->route('medico.dashboard')->with('error', 'No se encontró el perfil de médico asociado.');
        }

        $tieneRelacion = $medico->citas()->where('id_paciente', $paciente->id_paciente)->exists() ||
            RegistroClinico::where('id_medico', $medico->id_medico)
                ->whereHas('historial', fn ($q) => $q->where('id_paciente', $paciente->id_paciente))
                ->exists();

        if (! $tieneRelacion) {
            abort(403, 'No tiene autorización para acceder al expediente de este paciente.');
        }

        $historial = HistorialClinico::firstOrCreate([
            'id_paciente' => $paciente->id_paciente,
        ]);

        $ultimoRegistro = $historial->registros()->first();
        $totalConsultas = $historial->registros()->count();

        AuditoriaService::registrar(
            'Consultar historial',
            'historiales_clinicos',
            Auth::user()->nombreCompleto().' consultó el expediente de '.$paciente->nombreCompleto()
        );

        return view('medico.historial', compact('paciente', 'historial', 'ultimoRegistro', 'totalConsultas'));
    }

    public function store(Request $request, Paciente $paciente)
    {
        $medico = Auth::user()->medico;
        if (! $medico) {
            return redirect()->route('medico.dashboard')->with('error', 'No se encontró el perfil de médico asociado.');
        }

        $tieneRelacion = $medico->citas()->where('id_paciente', $paciente->id_paciente)->exists() ||
            RegistroClinico::where('id_medico', $medico->id_medico)
                ->whereHas('historial', fn ($q) => $q->where('id_paciente', $paciente->id_paciente))
                ->exists();

        if (! $tieneRelacion) {
            abort(403, 'No tiene autorización para registrar consultas en el expediente de este paciente.');
        }

        $request->validate([
            'peso' => 'nullable|numeric|min:0.5|max:400',
            'estatura' => 'nullable|numeric|min:30|max:250',
            'temperatura' => 'nullable|numeric|min:30|max:45',
            'presion_arterial' => ['nullable', 'string', 'max:20', 'regex:/^\d{2,3}\/\d{2,3}$/'],
            'motivo_consulta' => 'nullable|string|max:1000',
            'tratamiento' => 'nullable|string|max:2000',
            'diagnostico' => 'nullable|string|max:2000',
            'medicamentos' => 'nullable|string|max:2000',
            'observaciones' => 'nullable|string|max:2000',
        ], [
            'presion_arterial.regex' => 'El formato de presión arterial debe ser sistólica/diastólica (ej. 120/80).',
            'peso.min' => 'El peso debe ser al menos 0.5 kg.',
            'peso.max' => 'El peso no puede exceder los 400 kg.',
            'estatura.min' => 'La estatura debe ser al menos 30 cm.',
            'estatura.max' => 'La estatura no puede exceder los 250 cm.',
            'temperatura.min' => 'La temperatura debe ser al menos 30°C.',
            'temperatura.max' => 'La temperatura no puede exceder los 45°C.',
        ]);

        $historial = HistorialClinico::firstOrCreate([
            'id_paciente' => $paciente->id_paciente,
        ]);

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
