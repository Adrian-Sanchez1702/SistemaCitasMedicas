@extends('adminlte::auth.auth-page', ['auth_type' => 'register'])

@section('auth_header', 'Registro de Paciente')

@section('auth_body')

    <form action="{{ route('register') }}" method="POST">

        @csrf

        <div class="input-group mb-3">
            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" placeholder="Nombre"
                value="{{ old('nombre') }}" required>

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-user"></span>
                </div>
            </div>

            @error('nombre')
                <span class="invalid-feedback d-block">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input type="text" name="apellido_paterno"
                class="form-control @error('apellido_paterno') is-invalid @enderror" placeholder="Apellido paterno"
                value="{{ old('apellido_paterno') }}" required>

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-user"></span>
                </div>
            </div>

            @error('apellido_paterno')
                <span class="invalid-feedback d-block">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input type="text" name="apellido_materno"
                class="form-control @error('apellido_materno') is-invalid @enderror" placeholder="Apellido materno"
                value="{{ old('apellido_materno') }}">

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-user"></span>
                </div>
            </div>

            @error('apellido_materno')
                <span class="invalid-feedback d-block">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input type="text" name="telefono" class="form-control @error('telefono') is-invalid @enderror"
                placeholder="Teléfono" value="{{ old('telefono') }}">

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-phone"></span>
                </div>
            </div>

            @error('telefono')
                <span class="invalid-feedback d-block">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                placeholder="Correo electrónico" value="{{ old('email') }}" required>

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-envelope"></span>
                </div>
            </div>

            @error('email')
                <span class="invalid-feedback d-block">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                placeholder="Contraseña" required>

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                </div>
            </div>

            @error('password')
                <span class="invalid-feedback d-block">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirmar contraseña"
                required>

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            Registrarse
        </button>

    </form>

@stop

@section('auth_footer')

    <p class="text-center mb-2" style="font-size: 14px;">

        Al registrarte aceptas nuestro

        <a href="{{ asset('documentos/Aviso_Privacidad.pdf') }}" target="_blank">

            Aviso de Privacidad

        </a>.

    </p>

    <p class="my-0 text-center">

        <a href="{{ route('login') }}">

            ¿Ya tienes una cuenta? Inicia sesión

        </a>

    </p>

@stop
