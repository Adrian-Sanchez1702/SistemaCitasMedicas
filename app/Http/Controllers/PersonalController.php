<?php

namespace App\Http\Controllers;

use App\Models\Especialidad;
use App\Models\HistorialClinico;
use App\Models\Medico;
use App\Models\Rol;
use App\Models\User;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PersonalController extends Controller
{
    public function create()
    {
        return view('personal.create');
    }

    public function roles()
    {
        $rolesMedicoAdmin = Rol::whereIn('nombre', ['Administrador', 'Medico'])->pluck('id_rol');

        $usuarios = User::with('rol')
            ->where(function ($q) use ($rolesMedicoAdmin) {
                $q->whereNull('id_rol')
                    ->orWhereIn('id_rol', $rolesMedicoAdmin);
            })
            ->orderBy('nombre')
            ->get();

        $roles = Rol::whereIn('nombre', ['Administrador', 'Medico'])->get();

        return view('personal.roles', compact('usuarios', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:50'],
            'apellido_paterno' => ['required', 'string', 'max:50'],
            'apellido_materno' => ['nullable', 'string', 'max:50'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', 'unique:usuarios,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        User::create([
            'id_rol' => null,
            'nombre' => $request->nombre,
            'apellido_paterno' => $request->apellido_paterno,
            'apellido_materno' => $request->apellido_materno,
            'telefono' => $request->telefono,
            'email' => $request->email,
            'password' => $request->password,
            'estado' => true,
        ]);

        AuditoriaService::registrar('Registrar personal', 'usuarios', 'Nuevo personal: '.$request->nombre);

        return redirect()
            ->route('admin.roles')
            ->with('success', 'Usuario registrado correctamente.');
    }

    public function actualizarRol(Request $request, $id)
    {
        $request->validate([
            'id_rol' => 'required|exists:roles,id_rol',
        ]);

        $usuario = User::findOrFail($id);
        $rol = Rol::findOrFail($request->id_rol);

        $usuario->id_rol = $request->id_rol;
        $usuario->save();

        if ($rol->nombre === 'Medico' && ! $usuario->medico) {
            Medico::create([
                'id_usuario' => $usuario->id_usuario,
                'id_especialidad' => Especialidad::first()?->id_especialidad,
            ]);
        }

        AuditoriaService::registrar('Asignar rol', 'usuarios', $usuario->nombreCompleto().' → '.$rol->nombre);

        return redirect()
            ->route('admin.roles')
            ->with('success', 'Rol actualizado correctamente.');
    }

    public function destroy($id)
    {
        $usuario = User::findOrFail($id);
        $nombre = $usuario->nombreCompleto();
        $usuario->delete();

        AuditoriaService::registrar('Eliminar usuario', 'usuarios', 'Usuario eliminado: '.$nombre);

        return redirect()
            ->route('admin.roles')
            ->with('success', 'Usuario eliminado correctamente.');
    }
}
