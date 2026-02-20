@extends('layouts.main')
@section('contenido')
    <div class="container">
        <div class="row justify-content-around mt-5">
            <div class="col-md-4 mt-5">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Actualizar Usuario</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text text-center">
                        <form action="{{ route('registroU-update', $registro_usuario->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre"
                                    value="{{ $registro_usuario->nombre }}">
                            </div>
                            <div class="mb-3">
                                <label for="apellido" class="form-label">Apellido</label>
                                <input type="text" class="form-control" id="apellido" name="apellido"
                                    value="{{ $registro_usuario->apellido }}">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="{{ $registro_usuario->email }}">
                            </div>
                            <div class="mb-3">
                                <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                                <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento"
                                    value="{{ $registro_usuario->fecha_nacimiento }}">
                            </div>
                            <div class="mb-3 text-center">
                                <button type="submit" class="btn btn-primary">Actualizar</button>
                            </div>
                        </form>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
