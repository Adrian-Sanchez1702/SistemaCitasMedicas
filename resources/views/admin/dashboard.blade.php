@extends('layouts.medical')

@section('title', 'Panel Administrador')
@section('sidebar')
    <p class="sidebar-section">Panel</p>
    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-th-large"></i> Inicio
        </a>
        <a href="{{ route('admin.usuarios') }}" class="sidebar-link {{ request()->routeIs('admin.usuarios') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Usuarios
        </a>
        <a href="{{ route('admin.roles') }}" class="sidebar-link {{ request()->routeIs('admin.roles*') || request()->routeIs('admin.personal*') ? 'active' : '' }}">
            <i class="fas fa-user-cog"></i> Gestión de roles
        </a>
        <a href="{{ route('admin.citas') }}" class="sidebar-link {{ request()->routeIs('admin.citas') ? 'active' : '' }}">
            <i class="fas fa-calendar-alt"></i> Citas
        </a>
        <a href="{{ route('admin.actividad') }}" class="sidebar-link {{ request()->routeIs('admin.actividad') ? 'active' : '' }}">
            <i class="fas fa-history"></i> Actividad
        </a>
    </nav>
    <form method="POST" action="{{ route('logout') }}" style="padding:12px 16px;">
        @csrf
        <button type="submit" class="sidebar-link" style="width:100%;border:none;background:none;cursor:pointer;">
            <i class="fas fa-sign-out-alt"></i> Cerrar sesión
        </button>
    </form>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Bienvenido, Admin !!</h1>
    <a href="{{ route('admin.personal.create') }}" class="btn-outline">
        <i class="fas fa-user-plus"></i> Registrar usuario
    </a>
</div>

<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div>
            <div class="stat-number">{{ $totalUsuarios }}</div>
            <div class="stat-label">Total usuarios</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-stethoscope"></i></div>
        <div>
            <div class="stat-number">{{ $totalMedicos }}</div>
            <div class="stat-label">Médicos</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-user"></i></div>
        <div>
            <div class="stat-number">{{ $totalPacientes }}</div>
            <div class="stat-label">Pacientes</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
        <div>
            <div class="stat-number">{{ $citasMes }}</div>
            <div class="stat-label">Citas este mes</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-header-left">
            <i class="fas fa-users"></i> Usuarios registrados
        </div>
        <form method="GET" action="{{ route('admin.dashboard') }}">
            <div class="search-input">
                <i class="fas fa-search"></i>
                <input type="text" name="buscar" placeholder="Buscar usuario" value="{{ request('buscar') }}">
            </div>
        </form>
    </div>
    <div class="card-body" style="padding:0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($usuarios as $usuario)
                <tr>
                    <td>
                        <div class="user-cell">
                            <div class="avatar {{ $usuario->esMedico() ? 'avatar-blue' : 'avatar-green' }}">
                                {{ $usuario->iniciales() }}
                            </div>
                            {{ $usuario->nombreCompleto() }}
                        </div>
                    </td>
                    <td>{{ $usuario->email }}</td>
                    <td>
                        @if($usuario->rol)
                            <span class="badge {{ $usuario->esMedico() ? 'badge-outline-blue' : ($usuario->esPaciente() ? 'badge-outline-green' : 'badge-outline-blue') }}">
                                {{ $usuario->rol->nombre === 'Medico' ? 'Médico' : $usuario->rol->nombre }}
                            </span>
                        @else
                            <span class="badge badge-solid-gray">Sin rol</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-solid-green">{{ $usuario->estado ? 'Activo' : 'Inactivo' }}</span>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="{{ route('admin.roles') }}" class="action-btn" title="Gestionar"><i class="fas fa-pen"></i></a>
                            @if(!$usuario->esAdministrador())
                            <form method="POST" action="{{ route('admin.personal.destroy', $usuario->id_usuario) }}" style="display:inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-btn" title="Eliminar" onclick="return confirm('¿Eliminar usuario?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;padding:24px;color:#94a3b8;">No hay usuarios</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-header-left">
            <i class="fas fa-history"></i> Actividad reciente
        </div>
    </div>
    <div class="card-body">
        <ul class="activity-list">
            @forelse($actividades as $act)
            <li class="activity-item">
                <span class="activity-time">{{ $act->created_at->format('H:i') }} - hoy</span>
                <span class="badge {{ $act->accion === 'Sesión' ? 'badge-solid-blue' : ($act->accion === 'Agendar cita' || $act->accion === 'Cita' ? 'badge-solid-green' : 'badge-solid-gray') }}">
                    {{ $act->accion }}
                </span>
                <span>{{ $act->descripcion }}</span>
            </li>
            @empty
            <li style="color:#94a3b8;font-size:13px;">Sin actividad reciente</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
