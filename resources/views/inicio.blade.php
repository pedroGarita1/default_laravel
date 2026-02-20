@extends('layouts.main')
@section('contenido')
    @include('home/modals/modal_store_usuario')
    <div class="container">
        <div class="row justify-content-around mt-5">
            <div class="col-md-12">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>¡Error en la validación!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
            <div class="col-md-12 text-center">
                <h1>Bienvenido a la página de inicio</h1>
                <p>CRUD Prueba</p>
            </div>
            <div class="col-md-4 mt-5">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">CrearUsuarios</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text text-center">
                            <a href="" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#modalStoreUsuario">Crear Usuario</a>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4"></div>
            <div class="col-md-12 mt-2">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%">
                        <thead class="text-center">
                            <tr>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Email</th>
                                <th>Fecha de Nacimiento</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($registro_usuario as $user)
                                <tr>
                                    <td>{{ $user->nombre }}</td>
                                    <td>{{ $user->apellido }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($user->fecha_nacimiento)->format('d \d\e F \d\e\l Y') }}
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('view-editar-usuario', $user->id) }}"
                                            class="btn btn-warning">Editar</a>
                                        <form action="{{ route('registroU-destroy', $user->id) }}" method="POST"
                                            style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
