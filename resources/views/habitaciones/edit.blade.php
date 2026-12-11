@extends('adminlte::page')

@section('title', 'Editar Habitación - Hotel Divino')

@section('content_header')
    <h1>Editar Habitación {{ $habitacion->numero }}</h1>
@stop

@section('content')
    <div class="card">
        <form action="{{ route('habitaciones.update', $habitacion) }}" method="POST">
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
                    <div class="col-md-4 form-group">
                        <label>Número de Habitación</label>
                        <input type="text" name="numero" value="{{ old('numero', $habitacion->numero) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Tipo</label>
                        <select name="tipo" class="form-control" required>
                            @foreach (['Simple', 'Doble', 'Matrimonial', 'Suite'] as $tipo)
                                <option value="{{ $tipo }}" {{ old('tipo', $habitacion->tipo) == $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Precio por Noche (S/)</label>
                        <input type="number" step="0.01" name="precio" value="{{ old('precio', $habitacion->precio) }}" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Estado</label>
                        <select name="estado" class="form-control" required>
                            @foreach (['Disponible', 'Ocupada', 'Limpieza', 'Mantenimiento'] as $estado)
                                <option value="{{ $estado }}" {{ old('estado', $habitacion->estado) == $estado ? 'selected' : '' }}>{{ $estado }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-8 form-group">
                        <label>Descripción (opcional)</label>
                        <input type="text" name="descripcion" value="{{ old('descripcion', $habitacion->descripcion) }}" class="form-control">
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-warning">Actualizar Habitación</button>
                <a href="{{ route('habitaciones.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@stop