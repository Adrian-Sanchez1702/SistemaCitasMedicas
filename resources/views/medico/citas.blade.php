@extends('layouts.medical')

@section('title', 'Mis citas')
@section('sidebar')
    <p class="sidebar-section">Panel</p>
    <nav class="sidebar-nav">
        <a href="{{ route('medico.dashboard') }}" class="sidebar-link"><i class="fas fa-th-large"></i> Inicio</a>
        <a href="{{ route('medico.citas') }}" class="sidebar-link active"><i class="fas fa-calendar-alt"></i> Mis citas</a>
        <a href="{{ route('medico.pacientes') }}" class="sidebar-link"><i class="fas fa-users"></i> Mis pacientes</a>
    </nav>
@endsection

@section('content')
<h1 class="page-title" style="text-transform:none;margin-bottom:24px;">Mis citas</h1>

@forelse($citas as $cita)
<div class="appointment-card">
    <div class="appointment-time">
        <div class="time">{{ $cita->horaFormateada() }}</div>
        <div class="duration">{{ $cita->fechaFormateada() }}</div>
    </div>
    <div class="appointment-divider"></div>
    <div class="appointment-info">
        <div class="name">{{ $cita->paciente->nombreCompleto() }}</div>
        <div class="detail">{{ $cita->motivo_consulta ?? 'Consulta general' }}</div>
    </div>
    <div class="appointment-actions">
        <span class="status-pill badge-solid-{{ $cita->estado_cita === 'confirmada' ? 'green' : 'blue' }}">{{ $cita->estadoEtiqueta() }}</span>
        <a href="{{ route('medico.pacientes.historial', $cita->paciente) }}" class="btn-outline">Ver historial</a>
    </div>
</div>
@empty
<p style="color:#94a3b8;">No hay citas registradas.</p>
@endforelse
@endsection
