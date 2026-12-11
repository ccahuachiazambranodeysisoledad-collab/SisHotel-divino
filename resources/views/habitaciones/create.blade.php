@extends('adminlte::page')

@section('title', 'Nueva Habitación - Hotel Divino')

@section('content_header')
    <h1>Registrar Nueva Habitación</h1>
@stop

@section('content')
    <div class="card">
        <form action="{{ route('habitaciones.store') }}" method="POST">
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
                    <div class="col-md-4 form-group">
                        <label>Número de Habitación</label>
                        <input type="text" name="numero" value="{{ old('numero') }}" class="form-control" placeholder="Ej. 103" required>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Tipo</label>
                        <select name="tipo" class="form-control" required>
                            <option value="Simple" {{ old('tipo') == 'Simple' ? 'selected' : '' }}>Simple</option>
                            <option value="Doble" {{ old('tipo') == 'Doble' ? 'selected' : '' }}>Doble</option>
                            <option value="Matrimonial" {{ old('tipo') == 'Matrimonial' ? 'selected' : '' }}>Matrimonial</option>
                            <option value="Suite" {{ old('tipo') == 'Suite' ? 'selected' : '' }}>Suite</option>
                        </select>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Precio por Noche (S/)</label>
                        <input type="number" step="0.01" name="precio" value="{{ old('precio') }}" class="form-control" placeholder="0.00" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Estado</label>
                        <select name="estado" class="form-control" required>
                            <option value="Disponible" {{ old('estado') == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                            <option value="Ocupada" {{ old('estado') == 'Ocupada' ? 'selected' : '' }}>Ocupada</option>
                            <option value="Limpieza" {{ old('estado') == 'Limpieza' ? 'selected' : '' }}>Limpieza</option>
                            <option value="Mantenimiento" {{ old('estado') == 'Mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                        </select>
                    </div>
                    <div class="col-md-8 form-group">
                        <label>Descripción (opcional)</label>
                        <input type="text" name="descripcion" value="{{ old('descripcion') }}" class="form-control" placeholder="Ej. Vista a la calle, baño privado, TV cable">
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Guardar Habitación</button>
                <a href="{{ route('habitaciones.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@stop