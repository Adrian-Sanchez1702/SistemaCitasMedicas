<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rol;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class PersonalController extends Controller
{
    /**
     * Mostrar el formulario de registro de personal.
     */
    public function create()
    {
        return view('personal.create');
    }

    /**
     * Mostrar el formulario de gestion de roles.
     */
    public function roles()
    {
        $usuarios = User::with('rol')
            ->whereNull('id_rol')
            ->orWhereIn('id_rol', [1, 2])
            ->orderBy('nombre')
            ->get();

        $roles = Rol::whereIn('nombre', ['Administrador', 'Medico'])->get();    

        return view('personal.roles', compact('usuarios', 'roles'));
    }

    /**
     * Registrar un nuevo usuario del personal.
     */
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

            'password' => Hash::make($request->password),

            'estado' => true,

        ]);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Usuario registrado correctamente.');
    }


    public function actualizarRol(Request $request, $id)
    {
        $request->validate([
            'id_rol' => 'required|exists:roles,id_rol',
        ]);

        $usuario = User::findOrFail($id);

        $usuario->id_rol = $request->id_rol;

        $usuario->save();

        return redirect()
            ->route('roles.index')
            ->with('success', 'Rol actualizado correctamente.');
    }

    public function destroy($id)
    {
        $usuario = User::findOrFail($id);

        $usuario->delete();

        return redirect()
            ->route('roles.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }
}