@extends('adminlte::page')

@section('title', 'Registrar Personal')

@section('content_header')
    <h1>Registrar Personal</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Nuevo integrante del personal</h3>
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('personal.store') }}">

            @csrf

            <div class="row">

                <div class="col-md-6">

                    <label>Nombre(s)</label>

                    <input
                        type="text"
                        name="nombre"
                        class="form-control"
                        required>

                </div>

                <div class="col-md-6">

                    <label>Apellido paterno</label>

                    <input
                        type="text"
                        name="apellido_paterno"
                        class="form-control"
                        required>

                </div>

            </div>

            <br>

            <div class="row">

                <div class="col-md-6">

                    <label>Apellido materno</label>

                    <input
                        type="text"
                        name="apellido_materno"
                        class="form-control">

                </div>

                <div class="col-md-6">

                    <label>Teléfono</label>

                    <input
                        type="text"
                        name="telefono"
                        class="form-control">

                </div>

            </div>

            <br>

            <label>Correo electrónico</label>

            <input
                type="email"
                name="email"
                class="form-control"
                required>

            <br>

            <label>Contraseña</label>

            <input
                type="password"
                name="password"
                class="form-control"
                required>

            <br>

            <label>Confirmar contraseña</label>

            <input
                type="password"
                name="password_confirmation"
                class="form-control"
                required>

            <br>

            <button class="btn btn-primary">
                Guardar
            </button>

        </form>

    </div>

</div>

@stop