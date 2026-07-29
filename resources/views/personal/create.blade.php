@extends('layouts.medical')

@section('title', 'Registrar personal')
@section('sidebar')
    <p class="sidebar-section">Panel</p>
    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link"><i class="fas fa-th-large"></i> Inicio</a>
        <a href="{{ route('admin.roles') }}" class="sidebar-link active"><i class="fas fa-user-cog"></i> Gestión de roles</a>
    </nav>
@endsection

@section('content')
<h1 class="page-title" style="text-transform:none;margin-bottom:24px;">Registrar personal</h1>

<div class="card" style="max-width:700px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.personal.store') }}" class="consultation-form">
            @csrf
            <div class="form-row-2">
                <div class="form-field">
                    <label>Nombre(s)</label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}" required>
                </div>
                <div class="form-field">
                    <label>Apellido paterno</label>
                    <input type="text" name="apellido_paterno" value="{{ old('apellido_paterno') }}" required>
                </div>
            </div>
            <div class="form-row-2">
                <div class="form-field">
                    <label>Apellido materno</label>
                    <input type="text" name="apellido_materno" value="{{ old('apellido_materno') }}">
                </div>
                <div class="form-field">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" value="{{ old('telefono') }}">
                </div>
            </div>
            <div class="form-row-2">
                <div class="form-field">
                    <label>Correo electrónico</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div class="form-field">
                    <label>Contraseña</label>
                    <input type="password" name="password" required>
                </div>
            </div>
            <div class="form-field" style="margin-bottom:20px;">
                <label>Confirmar contraseña</label>
                <input type="password" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn-primary" style="width:auto;padding:12px 32px;">Registrar</button>
        </form>
    </div>
</div>
@endsection
