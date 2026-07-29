@extends('layouts.auth')

@section('content')
<div class="auth-card">
    <div class="auth-logo">
        <x-logo class="auth-logo" style="width:56px;height:56px"/>
    </div>
    <p class="auth-system-name">Sistema de Citas Médicas</p>
    <h1 class="auth-title">Bienvenido</h1>
    <p class="auth-subtitle">Sistema de citas médicas</p>

    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <label class="form-label">Correo electrónico</label>
            <div class="form-input-wrap">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" class="form-input" placeholder="ejemplo@correo.com"
                    value="{{ old('email') }}" required autofocus>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Contraseña</label>
            <div class="form-input-wrap">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" class="form-input" placeholder="••••••••••" required>
            </div>
        </div>
        <button type="submit" class="btn-primary">
            Iniciar sesión <i class="fas fa-arrow-right"></i>
        </button>
    </form>

    <p class="auth-footer">
        ¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a>
    </p>
</div>
@endsection
