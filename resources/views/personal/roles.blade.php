@extends('adminlte::page')

@section('title', 'Gestión de Roles')

@section('content_header')
    <h1>Gestión de Roles</h1>
@stop

@section('content')

    <div class="card">

        <div class="card-header">
            <h3 class="card-title">
                Personal registrado
            </h3>
        </div>

        <div class="card-body">

            @if (session('success'))
                <div id="mensajeExito" class="alert alert-success alert-dismissible fade show">

                    {{ session('success') }}



                </div>
            @endif

            <div class="row mb-3">

                <div class="col-md-4">

                    <input type="text" id="buscador" class="form-control" placeholder="Buscar por nombre o correo...">

                </div>

            </div>

            <table class="table table-bordered table-hover" id="tablaUsuarios">

                <thead class="table-primary">

                    <tr>

                        <th>Nombre</th>

                        <th>Correo</th>

                        <th>Rol actual</th>

                        <th>Nuevo rol</th>

                        <th>Acciones</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach ($usuarios as $usuario)
                        <tr>

                            <td>
                                {{ $usuario->nombre }}
                                {{ $usuario->apellido_paterno }}
                                {{ $usuario->apellido_materno }}
                            </td>

                            <td>
                                {{ $usuario->email }}
                            </td>

                            <td>

                                @if ($usuario->rol)
                                    @switch($usuario->rol->nombre)
                                        @case('Administrador')
                                            <span class="badge bg-danger">
                                                Administrador
                                            </span>
                                        @break

                                        @case('Medico')
                                            <span class="badge bg-primary">
                                                Médico
                                            </span>
                                        @break

                                        @default
                                            <span class="badge bg-secondary">
                                                {{ $usuario->rol->nombre }}
                                            </span>
                                    @endswitch
                                @else
                                    <span class="badge bg-secondary">
                                        Sin asignar
                                    </span>
                                @endif

                            </td>

                            <td>

                                <form action="{{ route('roles.update', $usuario->id_usuario) }}" method="POST"
                                    id="formRol{{ $usuario->id_usuario }}">

                                    @csrf

                                    <select name="id_rol" class="form-control">

                                        @if (!$usuario->rol)
                                            @foreach ($roles as $rol)
                                                <option value="{{ $rol->id_rol }}">
                                                    {{ $rol->nombre }}
                                                </option>
                                            @endforeach
                                        @else
                                            @foreach ($roles as $rol)
                                                @if ($rol->id_rol != $usuario->id_rol)
                                                    <option value="{{ $rol->id_rol }}">
                                                        {{ $rol->nombre }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        @endif

                                    </select>

                                </form>

                            </td>

                            <td>

                                <div style="display:flex; gap:10px;">

                                    <button type="submit" form="formRol{{ $usuario->id_usuario }}"
                                        class="btn btn-success">

                                        
                                        <i class="fas fa-edit"></i> Actualizar
                                        

                                    </button>

                                    <form action="{{ route('personal.destroy', $usuario->id_usuario) }}" method="POST"
                                        onsubmit="return confirm('¿Está seguro de eliminar este usuario?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger">

                                            <i class="fas fa-trash"></i> Eliminar

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

    </div>



    @section('js')

        <script>
            setTimeout(function() {

                let mensaje = document.getElementById('mensajeExito');

                if (mensaje) {

                    mensaje.classList.remove('show');

                    mensaje.classList.add('fade');

                    setTimeout(function() {

                        mensaje.remove();

                    }, 300);

                }

            }, 3000);


            // Buscador
            const buscador = document.getElementById('buscador');

            buscador.addEventListener('keyup', function() {

                let texto = this.value.toLowerCase();

                let filas = document.querySelectorAll('#tablaUsuarios tbody tr');

                filas.forEach(function(fila) {

                    let contenido = fila.textContent.toLowerCase();

                    if (contenido.indexOf(texto) > -1) {

                        fila.style.display = '';

                    } else {

                        fila.style.display = 'none';

                    }

                });

            });
        </script>

    @stop

@stop
