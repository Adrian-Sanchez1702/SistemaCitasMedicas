@extends('layouts.medical')

@section('title', 'Gestión de roles')
@section('sidebar')
    <p class="sidebar-section">Panel</p>
    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link"><i class="fas fa-th-large"></i> Inicio</a>
        <a href="{{ route('admin.roles') }}" class="sidebar-link active"><i class="fas fa-user-cog"></i> Gestión de roles</a>
    </nav>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title" style="text-transform:none;">Gestión de roles del personal</h1>
    <a href="{{ route('admin.personal.create') }}" class="btn-outline"><i class="fas fa-user-plus"></i> Registrar personal</a>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <table class="data-table">
            <thead>
                <tr><th>Nombre</th><th>Correo</th><th>Rol actual</th><th>Asignar rol</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->nombreCompleto() }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>
                        @if($usuario->rol)
                            <span class="badge badge-outline-blue">{{ $usuario->rol->nombre }}</span>
                        @else
                            <span class="badge badge-solid-gray">Sin rol</span>
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.roles.update', $usuario->id_usuario) }}" style="display:flex;gap:8px;align-items:center;">
                            @csrf
                            <select name="id_rol" style="border:1.5px solid #e2e8f0;border-radius:8px;padding:6px 10px;font-size:13px;">
                                @foreach($roles as $rol)
                                    <option value="{{ $rol->id_rol }}" {{ $usuario->id_rol == $rol->id_rol ? 'selected' : '' }}>{{ $rol->nombre }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn-outline" style="padding:6px 14px;font-size:12px;">Guardar</button>
                        </form>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.personal.destroy', $usuario->id_usuario) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="action-btn" onclick="return confirm('¿Eliminar?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;padding:24px;color:#94a3b8;">No hay personal pendiente</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
