@extends('adminlte::page')

@section('title', 'Editar Huésped - Hotel Divino')

@section('content_header')
    <h1>Editar Huésped: {{ $huesped->nombres }} {{ $huesped->apellidos }}</h1>
@stop

@section('content')
    <div class="card">
        <form action="{{ route('huespedes.update', $huesped) }}" method="POST">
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

                <div class="col-md-4 form-group">
                        <label>DNI (8 dígitos)</label>
                        <input
                            type="text"
                            name="dni"
                            value="{{ old('dni', $huesped->dni) }}"
                            class="form-control"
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
                        <input type="text" name="nombres" value="{{ old('nombres', $huesped->nombres) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Apellidos</label>
                        <input type="text" name="apellidos" value="{{ old('apellidos', $huesped->apellidos) }}" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Teléfono (opcional)</label>
                        <input type="text" name="telefono" value="{{ old('telefono', $huesped->telefono) }}" class="form-control">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Correo electrónico (opcional)</label>
                        <input type="email" name="email" value="{{ old('email', $huesped->email) }}" class="form-control">
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-warning">Actualizar Huésped</button>
                <a href="{{ route('huespedes.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@stop