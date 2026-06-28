@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Panel Principal</h1>
@stop

@section('content')

<div class="row">

    <div class="col-lg-12">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">
                    Bienvenido al Sistema de Citas Médicas
                </h3>

            </div>

            <div class="card-body">

                <h4>
                    Hola,
                    <strong>
                        {{ Auth::user()->nombre }}
                        {{ Auth::user()->apellido_paterno }}
                    </strong>
                </h4>

                <br>

                <p>
                    Has iniciado sesión correctamente.
                </p>

            </div>

        </div>

    </div>

</div>

@stop