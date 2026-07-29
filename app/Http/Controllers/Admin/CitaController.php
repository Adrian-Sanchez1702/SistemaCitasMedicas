<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CitaMedica;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index()
    {
        $citas = CitaMedica::with(['paciente.usuario', 'medico.usuario', 'medico.especialidad'])
            ->orderByDesc('fecha_cita')
            ->orderBy('hora_cita')
            ->get();

        return view('admin.citas', compact('citas'));
    }
}
