@extends('adminlte::page')

@section('title', 'Nuevo Huésped - Hotel Divino')

@section('content_header')
    <h1>Registrar Nuevo Huésped</h1>
@stop

@section('content')
    <div class="card">
        <form action="{{ route('huespedes.store') }}" method="POST">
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

                <div class="col-md-4 form-group">
                        <label>DNI (8 dígitos)</label>
                        <input
                            type="text"
                            name="dni"
                            value="{{ old('dni') }}"
                            class="form-control"
                            placeholder="Ej. 71234567"
                            maxlength="8"
                            minlength="8"
                            pattern="\d{8}"
                            inputmode="numeric"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 8)"
                            required
                        >
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Nombres</label>
                        <input type="text" name="nombres" value="{{ old('nombres') }}" class="form-control" required>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Apellidos</label>
                        <input type="text" name="apellidos" value="{{ old('apellidos') }}" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Teléfono (opcional)</label>
                        <input type="text" name="telefono" value="{{ old('telefono') }}" class="form-control" placeholder="Ej. 987654321">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Correo electrónico (opcional)</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="correo@ejemplo.com">
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Guardar Huésped</button>
                <a href="{{ route('huespedes.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@stop