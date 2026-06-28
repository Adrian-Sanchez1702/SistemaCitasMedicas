<?php

namespace App;

use Illuminate\Support\Facades\Auth;
use JeroenNoten\LaravelAdminLte\Menu\Filters\FilterInterface;

class AppMenuFilter implements FilterInterface
{
    public function transform($item)
    {
        if (!Auth::check()) {
            return $item;
        }

        $rol = Auth::user()->rol?->nombre;

        // Solo el Administrador puede ver Gestión de personal
        if (
            isset($item['text']) &&
            $item['text'] === 'Gestión de personal' &&
            $rol !== 'Administrador'
        ) {
            return false;
        }

        return $item;
    }
}