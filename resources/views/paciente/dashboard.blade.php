@extends('layouts.medical')

@section('title', 'Panel Paciente')
@section('sidebar')
    <p class="sidebar-section">Panel</p>
    <nav class="sidebar-nav">
        <a href="{{ route('paciente.dashboard') }}" class="sidebar-link {{ request()->routeIs('paciente.dashboard') ? 'active' : '' }}">
            <i class="fas fa-th-large"></i> Inicio
        </a>
        <a href="{{ route('paciente.citas.agendar') }}" class="sidebar-link {{ request()->routeIs('paciente.citas.agendar') ? 'active' : '' }}">
            <i class="fas fa-calendar-plus"></i> Agendar cita
        </a>
        <a href="{{ route('paciente.citas') }}" class="sidebar-link {{ request()->routeIs('paciente.citas') && !request()->routeIs('paciente.citas.agendar') ? 'active' : '' }}">
            <i class="fas fa-calendar-alt"></i> Mis citas
        </a>
    </nav>
    <p class="sidebar-section">Cuenta</p>
    <nav class="sidebar-nav">
        <a href="{{ route('profile.edit') }}" class="sidebar-link">
            <i class="fas fa-user-circle"></i> Mi perfil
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
    <div>
        <h1 class="page-title" style="text-transform:none;font-size:24px;">Hola, {{ Auth::user()->nombre }}</h1>
        <p class="page-subtitle">{{ now()->locale('es')->isoFormat('dddd D [de] MMMM [del] YYYY') }}</p>
    </div>
    <a href="{{ route('paciente.citas.agendar') }}" class="btn-outline">
        <i class="fas fa-calendar-plus"></i> Agendar cita
    </a>
</div>

<div class="stats-row stats-row-2">
    <div class="stat-card stat-card-center">
        <div class="stat-number">{{ $proximas->count() }}</div>
        <div class="stat-label">citas próximas</div>
    </div>
    <div class="stat-card stat-card-center">
        <div class="stat-number">{{ $totalCitas }}</div>
        <div class="stat-label">Total de citas</div>
    </div>
</div>

<div class="section-title"><i class="fas fa-calendar-check"></i> Próximas citas</div>

@forelse($proximas as $cita)
<div class="appointment-card">
    <div class="appointment-time">
        <div class="time">{{ $cita->horaFormateada() }}</div>
        <div class="duration">{{ $cita->fechaFormateada() }}</div>
    </div>
    <div class="appointment-divider"></div>
    <div class="appointment-info">
        <div class="name">{{ $cita->medico->nombreCompleto() }}</div>
        <div class="detail">{{ $cita->medico->especialidad?->nombre_especialidad ?? 'Medicina general' }}</div>
    </div>
    <div class="appointment-actions">
        <span class="status-pill badge-solid-{{ $cita->estado_cita === 'confirmada' ? 'green' : 'orange' }}">
            {{ $cita->estadoEtiqueta() }}
        </span>
        <form method="POST" action="{{ route('paciente.citas.destroy', $cita) }}">
            @csrf @method('DELETE')
            <button type="submit" class="btn-outline btn-outline-red" onclick="return confirm('¿Cancelar cita?')">
                <i class="fas fa-times"></i> cancelar
            </button>
        </form>
    </div>
</div>
@empty
<p style="color:#94a3b8;font-size:14px;margin-bottom:24px;">No tienes citas próximas.</p>
@endforelse

<div class="section-title" style="margin-top:28px;"><i class="fas fa-history"></i> Citas anteriores</div>

@forelse($anteriores as $cita)
<div class="appointment-card">
    <div class="appointment-time">
        <div class="time">{{ $cita->horaFormateada() }}</div>
        <div class="duration">{{ $cita->fechaFormateada() }}</div>
    </div>
    <div class="appointment-divider"></div>
    <div class="appointment-info">
        <div class="name">{{ $cita->medico->nombreCompleto() }}</div>
        <div class="detail">{{ $cita->medico->especialidad?->nombre_especialidad ?? 'Medicina general' }}</div>
    </div>
    <div class="appointment-actions">
        <span class="status-pill badge-solid-blue">{{ $cita->estadoEtiqueta() }}</span>
    </div>
</div>
@empty
<p style="color:#94a3b8;font-size:14px;">No hay citas anteriores.</p>
@endforelse
@endsection
