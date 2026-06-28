@extends('adminlte::page')

@section('title', 'Actualizar información')

@section('content_header')
    <h1>Actualizar información personal</h1>
@stop

@section('content')

    <div class="card">

        <div class="card-header">

            <h3 class="card-title">

                Mis datos

            </h3>

        </div>

        <div class="card-body">

            @if (session('success'))
                <div id="mensajeExito" class="alert alert-success">

                    {{ session('success') }}

                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST">

                @csrf
                @method('PATCH')

                <div class="row">

                    <div class="col-md-6">

                        <label>Nombre</label>

                        <input type="text" name="nombre" class="form-control"
                            value="{{ old('nombre', $usuario->nombre) }}">

                    </div>

                    <div class="col-md-6">

                        <label>Apellido paterno</label>

                        <input type="text" name="apellido_paterno" class="form-control"
                            value="{{ old('apellido_paterno', $usuario->apellido_paterno) }}">

                    </div>

                </div>

                <br>

                <div class="row">

                    <div class="col-md-6">

                        <label>Apellido materno</label>

                        <input type="text" name="apellido_materno" class="form-control"
                            value="{{ old('apellido_materno', $usuario->apellido_materno) }}">

                    </div>

                    <div class="col-md-6">

                        <label>Teléfono</label>

                        <input type="text" name="telefono" class="form-control"
                            value="{{ old('telefono', $usuario->telefono) }}">

                    </div>

                </div>

                <br>

                <label>Correo electrónico</label>

                <input type="email" name="email" class="form-control" value="{{ old('email', $usuario->email) }}">

                <br>

                <div class="d-flex">

                    <button type="submit" class="btn btn-primary">

                        <i class="fas fa-save"></i>

                        Guardar cambios

                    </button>

                    <a href="{{ route('dashboard') }}" class="btn btn-secondary ml-2">

                        <i class="fas fa-times"></i>

                        Cancelar

                    </a>

                </div>

            </form>

        </div>

    </div>

@stop

@section('js')

    <script>
        setTimeout(function() {

            let mensaje = document.getElementById('mensajeExito');

            if (mensaje) {

                mensaje.remove();

            }

        }, 3000);
    </script>

@stop
