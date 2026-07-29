@extends('layouts.medical')

@section('title', 'Mis pacientes')
@section('sidebar')
    <p class="sidebar-section">Panel</p>
    <nav class="sidebar-nav">
        <a href="{{ route('medico.dashboard') }}" class="sidebar-link"><i class="fas fa-th-large"></i> Inicio</a>
        <a href="{{ route('medico.citas') }}" class="sidebar-link"><i class="fas fa-calendar-alt"></i> Mis citas</a>
        <a href="{{ route('medico.pacientes') }}" class="sidebar-link active"><i class="fas fa-users"></i> Mis pacientes</a>
    </nav>
@endsection

@section('content')
<h1 class="page-title" style="text-transform:none;margin-bottom:24px;">Mis pacientes</h1>

<div class="card">
    <div class="card-body" style="padding:0;">
        <table class="data-table">
            <thead>
                <tr><th>Paciente</th><th>Correo</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($pacientes as $paciente)
                <tr>
                    <td>
                        <div class="user-cell">
                            <div class="avatar avatar-green">{{ $paciente->iniciales() }}</div>
                            {{ $paciente->nombreCompleto() }}
                        </div>
                    </td>
                    <td>{{ $paciente->usuario->email }}</td>
                    <td>
                        <a href="{{ route('medico.pacientes.historial', $paciente) }}" class="btn-outline">Ver historial</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align:center;padding:24px;color:#94a3b8;">Sin pacientes asignados</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
