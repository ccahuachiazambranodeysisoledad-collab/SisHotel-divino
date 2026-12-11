@extends('adminlte::page')

@section('title', 'Gestionar Reserva - Hotel Divino')

@section('content_header')
    <h1>Gestionar Reserva / Salida #{{ $reserva->id }}</h1>
@stop

@section('content')
    <div class="card">
        <form action="{{ route('reservas.update', $reserva) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="habitacion_id" value="{{ $reserva->habitacion_id }}">
            <input type="hidden" name="huesped_id" value="{{ $reserva->huesped_id }}">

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

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Habitación</label>
                        <input type="text" class="form-control bg-light" value="Hab. {{ $reserva->habitacion->numero }} - {{ $reserva->habitacion->tipo }} (S/ {{ number_format($reserva->habitacion->precio, 2) }}/noche)" readonly>
                    </div>
                    <div class="col-md-4">
                        <label>Huésped</label>
                        <input type="text" class="form-control bg-light" value="{{ $reserva->huesped->dni }} - {{ $reserva->huesped->apellidos }}, {{ $reserva->huesped->nombres }}" readonly>
                    </div>
                    <div class="col-md-4">
                        <label>Monto Total Registrado</label>
                        <input type="text" class="form-control fw-bold bg-light" value="S/ {{ number_format($reserva->total, 2) }}" readonly>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 form-group mb-3">
                        <label>Fecha de Entrada</label>
                        <input type="date" name="fecha_entrada" value="{{ old('fecha_entrada', $reserva->fecha_entrada) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4 form-group mb-3">
                        <label>Fecha de Salida</label>
                        <input type="date" name="fecha_salida" value="{{ old('fecha_salida', $reserva->fecha_salida) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4 form-group mb-3">
                        <label>Estado de la Reserva</label>
                        <select name="estado" id="estado_reserva" class="form-control" required>
                            <option value="Activa" {{ old('estado', $reserva->estado) == 'Activa' ? 'selected' : '' }}>Activa (Habitación Ocupada)</option>
                            <option value="Finalizada" {{ old('estado', $reserva->estado) == 'Finalizada' ? 'selected' : '' }}>Finalizada / Check-out (Pasa a Limpieza)</option>
                            <option value="Cancelada" {{ old('estado', $reserva->estado) == 'Cancelada' ? 'selected' : '' }}>Cancelada (Pasa a Disponible)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group mt-2" id="bloque_pago_completado">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="pago_completado" name="pago_completado" value="1" {{ old('pago_completado', $reserva->total > 0 ? '1' : '') ? 'checked' : '' }}>
                        <label class="custom-control-label" for="pago_completado">
                            Verifico que el pago de S/ {{ number_format($reserva->total, 2) }} está completado para registrar la salida
                        </label>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-warning">Guardar Cambios</button>
                <a href="{{ route('reservas.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>

    <script>
        function togglePagoSalida() {
            const estado = document.getElementById('estado_reserva').value;
            const checkbox = document.getElementById('pago_completado');
            if (estado === 'Finalizada') {
                checkbox.required = true;
            } else {
                checkbox.required = false;
            }
        }

        document.getElementById('estado_reserva').addEventListener('change', togglePagoSalida);
        window.addEventListener('DOMContentLoaded', togglePagoSalida);
    </script>
@stop