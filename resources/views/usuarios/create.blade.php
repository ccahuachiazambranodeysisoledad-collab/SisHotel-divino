@extends('adminlte::page')

@section('title', 'Nuevo Usuario - Hotel Divino')

@section('content_header')
    <h1>Registrar Nuevo Usuario</h1>
@stop

@section('content')
    <div class="card">
        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf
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
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label>Correo electrónico</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label>Contraseña (mínimo 6 caracteres)</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label>Rol</label>
                        <select name="role" class="form-control" required>
                            <option value="recepcionista" {{ old('role') == 'recepcionista' ? 'selected' : '' }}>Recepcionista</option>
                            <option value="limpieza" {{ old('role') == 'limpieza' ? 'selected' : '' }}>Limpieza</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrador</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Guardar Usuario</button>
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@stop