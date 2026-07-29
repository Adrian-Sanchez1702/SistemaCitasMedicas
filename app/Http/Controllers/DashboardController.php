<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->esAdministrador()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->esMedico()) {
            return redirect()->route('medico.dashboard');
        }

        if ($user->esPaciente()) {
            return redirect()->route('paciente.dashboard');
        }

        return redirect()->route('login');
    }
}
