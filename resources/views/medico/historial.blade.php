@extends('layouts.medical')

@section('title', 'Historial clínico')
@section('sidebar')
    <p class="sidebar-section">Panel</p>
    <nav class="sidebar-nav">
        <a href="{{ route('medico.dashboard') }}" class="sidebar-link">
            <i class="fas fa-th-large"></i> Inicio
        </a>
        <a href="{{ route('medico.citas') }}" class="sidebar-link">
            <i class="fas fa-calendar-alt"></i> Mis citas
        </a>
        <a href="{{ route('medico.pacientes') }}" class="sidebar-link active">
            <i class="fas fa-users"></i> Mis pacientes
        </a>
    </nav>
    <p class="sidebar-section">Cuenta</p>
    <nav class="sidebar-nav">
        <a href="{{ route('profile.edit') }}" class="sidebar-link">
            <i class="fas fa-user-circle"></i> Mi perfil
        </a>
    </nav>
@endsection

@section('content')
<div class="breadcrumb">
    <a href="{{ route('medico.pacientes') }}">Mis pacientes</a> / {{ $paciente->nombreCompleto() }}
</div>

<h1 class="page-title" style="text-transform:none;font-size:24px;margin-bottom:20px;">Historial clínico</h1>

<div class="card">
    <div class="patient-header">
        <div class="patient-info-left">
            <div class="avatar avatar-green" style="width:48px;height:48px;font-size:16px;">{{ $paciente->iniciales() }}</div>
            <div>
                <div style="font-size:18px;font-weight:700;">{{ $paciente->nombreCompleto() }}</div>
                <div class="patient-meta">
                    {{ $paciente->edad() ?? '—' }} años —
                    {{ $paciente->usuario->email }} —
                    paciente desde {{ $paciente->created_at->locale('es')->isoFormat('MMMM [del] YYYY') }}
                </div>
            </div>
        </div>
        <div class="patient-stats">
            <span class="badge badge-solid-green">{{ $totalConsultas }} consultas</span>
            <div style="font-size:12px;color:#94a3b8;margin-top:6px;">
                Última visita: {{ $ultimoRegistro ? $ultimoRegistro->fecha->locale('es')->isoFormat('D MMM YY') : '—' }}
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-header-left">Última Consulta</div>
        <button type="submit" form="historial-form" class="btn-outline">
            <i class="fas fa-save"></i> Guardar consulta
        </button>
    </div>
    <div class="card-body">
        <form id="historial-form" method="POST" action="{{ route('medico.pacientes.historial.store', $paciente) }}" class="consultation-form">
            @csrf
            <p class="form-section-title">Signos vitales</p>
            <div class="form-row">
                <div class="form-field">
                    <label>Peso (kg)</label>
                    <input type="number" step="0.1" name="peso" value="{{ old('peso', $ultimoRegistro?->peso) }}">
                </div>
                <div class="form-field">
                    <label>Estatura (cm)</label>
                    <input type="number" step="0.1" name="estatura" value="{{ old('estatura', $ultimoRegistro?->estatura) }}">
                </div>
                <div class="form-field">
                    <label>Temperatura °C</label>
                    <input type="number" step="0.1" name="temperatura" value="{{ old('temperatura', $ultimoRegistro?->temperatura) }}">
                </div>
                <div class="form-field">
                    <label>Presión arterial</label>
                    <input type="text" name="presion_arterial" value="{{ old('presion_arterial', $ultimoRegistro?->presion_arterial ?? '120/80') }}">
                </div>
            </div>

            <p class="form-section-title">Información clínica</p>
            <div class="form-row-2">
                <div class="form-field">
                    <label>Motivo consulta</label>
                    <textarea name="motivo_consulta" rows="4">{{ old('motivo_consulta', $ultimoRegistro?->motivo_consulta ?? 'Dolor de cabeza frecuente durante los últimos 5 días...') }}</textarea>
                </div>
                <div class="form-field">
                    <label>Tratamiento indicado</label>
                    <textarea name="tratamiento" rows="4">{{ old('tratamiento', $ultimoRegistro?->tratamiento ?? 'Paracetamol 500mg c/8hrs por 5 días...') }}</textarea>
                </div>
            </div>
            <div class="form-row-2">
                <div class="form-field">
                    <label>Diagnóstico</label>
                    <textarea name="diagnostico" rows="3">{{ old('diagnostico', $ultimoRegistro?->diagnostico) }}</textarea>
                </div>
                <div class="form-field">
                    <label>Medicamentos</label>
                    <textarea name="medicamentos" rows="3">{{ old('medicamentos', $ultimoRegistro?->medicamentos) }}</textarea>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
