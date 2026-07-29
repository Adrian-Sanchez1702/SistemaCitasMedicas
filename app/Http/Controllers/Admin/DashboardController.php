<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditoriaActividad;
use App\Models\CitaMedica;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Rol;
use App\Models\User;
use App\Services\AuditoriaService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $usuarios = User::with('rol')
            ->when($request->buscar, function ($q, $buscar) {
                $q->where(function ($query) use ($buscar) {
                    $query->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('apellido_paterno', 'like', "%{$buscar}%")
                        ->orWhere('email', 'like', "%{$buscar}%");
                });
            })
            ->orderBy('nombre')
            ->get();

        $actividades = AuditoriaActividad::with('usuario')
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'totalUsuarios' => User::count(),
            'totalMedicos' => Medico::count(),
            'totalPacientes' => Paciente::count(),
            'citasMes' => CitaMedica::whereMonth('fecha_cita', now()->month)
                ->whereYear('fecha_cita', now()->year)
                ->where('estado_cita', '!=', 'cancelada')
                ->count(),
            'usuarios' => $usuarios,
            'actividades' => $actividades,
        ]);
    }
}
