<?php

namespace App\Http\Controllers\Paciente;

use App\Http\Controllers\Controller;
use App\Models\CitaMedica;
use App\Models\Medico;
use App\Services\AuditoriaService;
use App\Services\CitaService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CitaController extends Controller
{
    public function __construct(private CitaService $citaService) {}

    public function agendar(Request $request)
    {
        $medicos = Medico::with(['usuario', 'especialidad'])->get();
        $medicoSeleccionado = $request->medico
            ? Medico::with(['usuario', 'especialidad'])->find($request->medico)
            : $medicos->first();

        $mes = (int) ($request->mes ?? now()->month);
        $anio = (int) ($request->anio ?? now()->year);
        $fecha = $request->fecha ?? now()->toDateString();
        $hora = $request->hora;

        $horariosOcupados = $medicoSeleccionado
            ? $this->citaService->horariosOcupados($medicoSeleccionado->id_medico, $fecha)
            : [];

        $fechasConCitas = $medicoSeleccionado
            ? $this->citaService->fechasConCitas($medicoSeleccionado->id_medico, $mes, $anio)
            : [];

        return view('paciente.agendar', [
            'medicos' => $medicos,
            'medicoSeleccionado' => $medicoSeleccionado,
            'mes' => $mes,
            'anio' => $anio,
            'fecha' => $fecha,
            'hora' => $hora,
            'horarios' => Medico::horariosDisponibles(),
            'horariosOcupados' => $horariosOcupados,
            'fechasConCitas' => $fechasConCitas,
        ]);
    }

    private function obtenerPaciente(): \App\Models\Paciente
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

        return $paciente;
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_medico' => 'required|exists:medicos,id_medico',
            'fecha_cita' => 'required|date',
            'hora_cita' => 'required',
            'motivo_consulta' => 'nullable|string|max:500',
        ]);

        $this->citaService->validarAgendamiento(
            $request->id_medico,
            $request->fecha_cita,
            Carbon::parse($request->hora_cita)->format('H:i')
        );

        $paciente = $this->obtenerPaciente();

        $cita = CitaMedica::create([
            'id_paciente' => $paciente->id_paciente,
            'id_medico' => $request->id_medico,
            'fecha_cita' => $request->fecha_cita,
            'hora_cita' => $request->hora_cita,
            'motivo_consulta' => $request->motivo_consulta,
            'estado_cita' => 'confirmada',
        ]);

        AuditoriaService::registrar(
            'Agendar cita',
            'citas_medicas',
            Auth::user()->nombreCompleto().' agendó cita para '.$cita->fecha_cita->format('d M Y')
        );

        return redirect()
            ->route('paciente.dashboard')
            ->with('success', 'Cita agendada correctamente.');
    }

    public function index()
    {
        $paciente = $this->obtenerPaciente();

        $citas = CitaMedica::with(['medico.usuario', 'medico.especialidad'])
            ->where('id_paciente', $paciente->id_paciente)
            ->orderByDesc('fecha_cita')
            ->get();

        return view('paciente.citas', compact('citas'));
    }

    public function destroy(CitaMedica $cita)
    {
        $paciente = $this->obtenerPaciente();

        if ($cita->id_paciente !== $paciente->id_paciente) {
            abort(403);
        }

        $cita->update(['estado_cita' => 'cancelada']);

        AuditoriaService::registrar(
            'Cancelar cita',
            'citas_medicas',
            Auth::user()->nombreCompleto().' canceló cita #'.$cita->id_cita
        );

        return back()->with('success', 'Cita cancelada correctamente.');
    }
}
