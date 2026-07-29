@extends('layouts.medical')

@section('title', 'Mis citas')
@section('sidebar')
    <p class="sidebar-section">Panel</p>
    <nav class="sidebar-nav">
        <a href="{{ route('paciente.dashboard') }}" class="sidebar-link"><i class="fas fa-th-large"></i> Inicio</a>
        <a href="{{ route('paciente.citas.agendar') }}" class="sidebar-link"><i class="fas fa-calendar-plus"></i> Agendar cita</a>
        <a href="{{ route('paciente.citas') }}" class="sidebar-link active"><i class="fas fa-calendar-alt"></i> Mis citas</a>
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
        <div class="name">{{ $cita->medico->nombreCompleto() }}</div>
        <div class="detail">{{ $cita->motivo_consulta ?? $cita->medico->especialidad?->nombre_especialidad }}</div>
    </div>
    <div class="appointment-actions">
        <span class="status-pill badge-solid-{{ match($cita->estado_cita) { 'confirmada' => 'green', 'pendiente' => 'orange', 'completada' => 'blue', default => 'gray' } }}">
            {{ $cita->estadoEtiqueta() }}
        </span>
        @if(!in_array($cita->estado_cita, ['cancelada', 'completada']))
        <form method="POST" action="{{ route('paciente.citas.destroy', $cita) }}">
            @csrf @method('DELETE')
            <button type="submit" class="btn-outline btn-outline-red" onclick="return confirm('¿Cancelar?')"><i class="fas fa-times"></i> cancelar</button>
        </form>
        @endif
    </div>
</div>
@empty
<p style="color:#94a3b8;">No tienes citas registradas.</p>
@endforelse
@endsection
