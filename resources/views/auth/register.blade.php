@extends('layouts.auth')

@section('content')
<div class="auth-card" style="max-width:480px;">
    <div class="auth-logo"><x-logo style="width:56px;height:56px;color:#1a6fc4"/></div>
    <p class="auth-system-name">Sistema de Citas Médicas</p>
    <h1 class="auth-title">Registro</h1>
    <p class="auth-subtitle">Registro de paciente</p>

    @if ($errors->any())
        <div class="alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-group">
            <label class="form-label">Nombre(s)</label>
            <div class="form-input-wrap"><i class="fas fa-user"></i><input type="text" name="nombre" class="form-input" value="{{ old('nombre') }}" required></div>
        </div>
        <div class="form-group">
            <label class="form-label">Apellido paterno</label>
            <div class="form-input-wrap"><i class="fas fa-user"></i><input type="text" name="apellido_paterno" class="form-input" value="{{ old('apellido_paterno') }}" required></div>
        </div>
        <div class="form-group">
            <label class="form-label">Apellido materno</label>
            <div class="form-input-wrap"><i class="fas fa-user"></i><input type="text" name="apellido_materno" class="form-input" value="{{ old('apellido_materno') }}"></div>
        </div>
        <div class="form-group">
            <label class="form-label">Teléfono</label>
            <div class="form-input-wrap"><i class="fas fa-phone"></i><input type="text" name="telefono" class="form-input" value="{{ old('telefono') }}"></div>
        </div>
        <div class="form-group">
            <label class="form-label">Correo electrónico</label>
            <div class="form-input-wrap"><i class="fas fa-envelope"></i><input type="email" name="email" class="form-input" value="{{ old('email') }}" required></div>
        </div>
        <div class="form-group">
            <label class="form-label">Contraseña</label>
            <div class="form-input-wrap"><i class="fas fa-lock"></i><input type="password" name="password" class="form-input" required></div>
        </div>
        <div class="form-group">
            <label class="form-label">Confirmar contraseña</label>
            <div class="form-input-wrap"><i class="fas fa-lock"></i><input type="password" name="password_confirmation" class="form-input" required></div>
        </div>
        <button type="submit" class="btn-primary">Registrarse <i class="fas fa-arrow-right"></i></button>
    </form>
    <p class="auth-footer">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
</div>
@endsection
