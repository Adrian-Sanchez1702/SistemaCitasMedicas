<?php

namespace App\Services;

use App\Models\AuditoriaActividad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditoriaService
{
    public static function registrar(string $accion, ?string $tabla = null, ?string $descripcion = null, ?int $userId = null): void
    {
        AuditoriaActividad::create([
            'id_usuario' => $userId ?? Auth::id(),
            'accion' => $accion,
            'tabla_afectada' => $tabla,
            'descripcion' => $descripcion,
            'ip_usuario' => request()->ip(),
        ]);
    }
}
