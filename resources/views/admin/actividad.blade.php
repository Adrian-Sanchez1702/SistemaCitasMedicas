@extends('layouts.medical')

@section('title', 'Actividad del sistema')
@section('sidebar')
    <p class="sidebar-section">Panel</p>
    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link"><i class="fas fa-th-large"></i> Inicio</a>
        <a href="{{ route('admin.usuarios') }}" class="sidebar-link"><i class="fas fa-users"></i> Usuarios</a>
        <a href="{{ route('admin.roles') }}" class="sidebar-link"><i class="fas fa-user-cog"></i> Gestión de roles</a>
        <a href="{{ route('admin.citas') }}" class="sidebar-link"><i class="fas fa-calendar-alt"></i> Citas</a>
        <a href="{{ route('admin.actividad') }}" class="sidebar-link active"><i class="fas fa-history"></i> Actividad</a>
    </nav>
@endsection

@section('content')
<h1 class="page-title" style="text-transform:none;margin-bottom:24px;">Actividad del sistema</h1>

<div class="card">
    <div class="card-body">
        <ul class="activity-list">
            @forelse($actividades as $act)
            <li class="activity-item">
                <span class="activity-time">{{ $act->created_at->format('d/m/Y H:i') }}</span>
                <span class="badge badge-solid-blue">{{ $act->accion }}</span>
                <span>{{ $act->descripcion }}</span>
            </li>
            @empty
            <li style="color:#94a3b8;">Sin actividad registrada</li>
            @endforelse
        </ul>
        {{ $actividades->links() }}
    </div>
</div>
@endsection
