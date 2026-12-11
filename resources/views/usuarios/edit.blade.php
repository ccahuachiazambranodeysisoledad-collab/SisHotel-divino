@extends('adminlte::page')

@section('title', 'Editar Usuario - Hotel Divino')

@section('content_header')
    <h1>Editar Usuario: {{ $usuario->name }}</h1>
@stop

@section('content')
    <div class="card">
        <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label>Nombre completo</label>
                        <input type="text" name="name" value="{{ old('name', $usuario->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label>Correo electrónico</label>
                        <input type="email" name="email" value="{{ old('email', $usuario->email) }}" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label>Nueva contraseña (déjala en blanco para no cambiarla)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label>Rol</label>
                        <select name="role" class="form-control" required>
                            @foreach (['admin', 'recepcionista', 'limpieza'] as $rol)
                                <option value="{{ $rol }}" {{ old('role', $usuario->role) == $rol ? 'selected' : '' }}>{{ ucfirst($rol) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-warning">Actualizar Usuario</button>
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@stop