@extends('layouts.medical')

@section('title', 'Panel Médico')
@section('sidebar')
    <p class="sidebar-section">Panel</p>
    <nav class="sidebar-nav">
        <a href="{{ route('medico.dashboard') }}" class="sidebar-link {{ request()->routeIs('medico.dashboard') ? 'active' : '' }}">
            <i class="fas fa-th-large"></i> Inicio
        </a>
        <a href="{{ route('medico.citas') }}" class="sidebar-link {{ request()->routeIs('medico.citas') ? 'active' : '' }}">
            <i class="fas fa-calendar-alt"></i> Mis citas
        </a>
        <a href="{{ route('medico.pacientes') }}" class="sidebar-link {{ request()->routeIs('medico.pacientes*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Mis pacientes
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
        <h1 class="page-title" style="text-transform:none;font-size:24px;">
            Buenos días, {{ Auth::user()->nombre }} {{ Auth::user()->apellido_paterno }}!!
        </h1>
        <p class="page-subtitle">{{ now()->locale('es')->isoFormat('dddd D [de] MMMM [del] YYYY') }}</p>
    </div>
    <span class="status-consulta">En consulta</span>
</div>

<div class="stats-row">
    <div class="stat-card stat-card-gradient stat-card-center">
        <div class="stat-number">{{ $totalHoy }}</div>
        <div class="stat-label">Citas hoy</div>
    </div>
    <div class="stat-card stat-card-gradient stat-card-center">
        <div class="stat-number">{{ $totalSemana }}</div>
        <div class="stat-label">Esta semana</div>
    </div>
    <div class="stat-card stat-card-gradient stat-card-center">
        <div class="stat-number">{{ $totalPacientes }}</div>
        <div class="stat-label">Mis pacientes</div>
    </div>
    <div class="stat-card stat-card-gradient stat-card-center">
        <div class="stat-number">{{ $pendientes }}</div>
        <div class="stat-label">Pendientes</div>
    </div>
</div>

<div class="section-title"><i class="fas fa-calendar-day"></i> Agenda de hoy</div>

@forelse($citasHoy as $cita)
<div class="appointment-card">
    <div class="appointment-time">
        <div class="time">{{ $cita->horaFormateada() }}</div>
        <div class="duration">30 min</div>
    </div>
    <div class="appointment-divider"></div>
    <div class="appointment-info">
        <div class="name">{{ $cita->paciente->nombreCompleto() }}</div>
        <div class="detail">{{ $cita->motivo_consulta ?? 'Consulta general' }}</div>
    </div>
    <div class="appointment-actions">
        <span class="status-pill badge-solid-{{ $cita->estado_cita === 'confirmada' ? 'green' : 'blue' }}">
            {{ $cita->estadoEtiqueta() }}
        </span>
        <a href="{{ route('medico.pacientes.historial', $cita->paciente) }}" class="btn-outline">Ver historial</a>
    </div>
</div>
@empty
<p style="color:#94a3b8;font-size:14px;">No hay citas programadas para hoy.</p>
@endforelse
@endsection
