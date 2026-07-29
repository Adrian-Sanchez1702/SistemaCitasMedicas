@extends('layouts.medical')

@section('title', 'Citas')
@section('sidebar')
    <p class="sidebar-section">Panel</p>
    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link"><i class="fas fa-th-large"></i> Inicio</a>
        <a href="{{ route('admin.usuarios') }}" class="sidebar-link"><i class="fas fa-users"></i> Usuarios</a>
        <a href="{{ route('admin.roles') }}" class="sidebar-link"><i class="fas fa-user-cog"></i> Gestión de roles</a>
        <a href="{{ route('admin.citas') }}" class="sidebar-link active"><i class="fas fa-calendar-alt"></i> Citas</a>
        <a href="{{ route('admin.actividad') }}" class="sidebar-link"><i class="fas fa-history"></i> Actividad</a>
    </nav>
@endsection

@section('content')
<h1 class="page-title" style="text-transform:none;margin-bottom:24px;">Citas del sistema</h1>

<div class="card">
    <div class="card-body" style="padding:0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Paciente</th>
                    <th>Médico</th>
                    <th>Especialidad</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($citas as $cita)
                <tr>
                    <td>{{ $cita->fecha_cita->format('d/m/Y') }}</td>
                    <td>{{ $cita->horaFormateada() }}</td>
                    <td>{{ $cita->paciente->nombreCompleto() }}</td>
                    <td>{{ $cita->medico->nombreCompleto() }}</td>
                    <td>{{ $cita->medico->especialidad?->nombre_especialidad ?? '—' }}</td>
                    <td><span class="badge badge-solid-green">{{ $cita->estadoEtiqueta() }}</span></td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:24px;color:#94a3b8;">No hay citas</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
