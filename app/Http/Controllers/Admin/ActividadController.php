<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditoriaActividad;

class ActividadController extends Controller
{
    public function index()
    {
        $actividades = AuditoriaActividad::with('usuario')
            ->latest()
            ->paginate(20);

        return view('admin.actividad', compact('actividades'));
    }
}
