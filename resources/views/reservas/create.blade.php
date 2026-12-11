@extends('adminlte::page')

@section('title', 'Nueva Reserva - Hotel Divino')

@section('content_header')
    <h1>Registrar Nueva Reserva</h1>
@stop

@section('content')
    <div class="card">
        <form action="{{ route('reservas.store') }}" method="POST">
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
                        <label>Habitación Disponible</label>
                        <select name="habitacion_id" id="habitacion_id" class="form-control" required>
                            <option value="">-- Seleccionar habitación --</option>
                            @foreach ($habitaciones as $hab)
                                <option value="{{ $hab->id }}" data-precio="{{ $hab->precio }}" {{ old('habitacion_id') == $hab->id ? 'selected' : '' }}>
                                    Hab. {{ $hab->numero }} - {{ $hab->tipo }} (S/ {{ number_format($hab->precio, 2) }} / noche)
                                </option>
                            @endforeach
                        </select>
                        @if ($habitaciones->isEmpty())
                            <small class="text-danger">No hay habitaciones en estado "Disponible" en este momento.</small>
                        @endif
                    </div>

                    <div class="col-md-6 form-group mb-3">
                        <label>Huésped</label>
                        <select name="huesped_id" class="form-control" required>
                            <option value="">-- Seleccionar huésped --</option>
                            @foreach ($huespedes as $huesped)
                                <option value="{{ $huesped->id }}" {{ old('huesped_id') == $huesped->id ? 'selected' : '' }}>
                                    {{ $huesped->dni }} - {{ $huesped->apellidos }}, {{ $huesped->nombres }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 form-group mb-3">
                        <label>Fecha de Entrada</label>
                        <input type="date" name="fecha_entrada" id="fecha_entrada" value="{{ old('fecha_entrada', date('Y-m-d')) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4 form-group mb-3">
                        <label>Fecha de Salida</label>
                        <input type="date" name="fecha_salida" id="fecha_salida" value="{{ old('fecha_salida', date('Y-m-d', strtotime('+1 day'))) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4 form-group mb-3">
                        <label>Total a Cobrar al Ingreso</label>
                        <input type="text" id="total_estimado" class="form-control fw-bold bg-light" value="S/ 0.00" readonly>
                    </div>
                </div>

                <div class="form-group mt-2">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="pago_confirmado" name="pago_confirmado" value="1" {{ old('pago_confirmado') ? 'checked' : '' }} required>
                        <label class="custom-control-label" for="pago_confirmado">
                            Confirmo que se realizó el cobro total de la estadía al momento del ingreso
                        </label>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Confirmar Reserva y Cobro</button>
                <a href="{{ route('reservas.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>

    <script>
        function calcularTotal() {
            const selectHab = document.getElementById('habitacion_id');
            const entrada = document.getElementById('fecha_entrada').value;
            const salida = document.getElementById('fecha_salida').value;
            const totalInput = document.getElementById('total_estimado');

            const option = selectHab.options[selectHab.selectedIndex];
            const precio = option ? parseFloat(option.getAttribute('data-precio') || 0) : 0;

            if (precio > 0 && entrada && salida) {
                const f1 = new Date(entrada);
                const f2 = new Date(salida);
                const diffTime = f2 - f1;
                const noches = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                if (noches > 0) {
                    totalInput.value = 'S/ ' + (noches * precio).toFixed(2) + ' (' + noches + ' noche' + (noches > 1 ? 's' : '') + ')';
                    return;
                }
            }
            totalInput.value = 'S/ 0.00';
        }

        document.getElementById('habitacion_id').addEventListener('change', calcularTotal);
        document.getElementById('fecha_entrada').addEventListener('change', calcularTotal);
        document.getElementById('fecha_salida').addEventListener('change', calcularTotal);
        window.addEventListener('DOMContentLoaded', calcularTotal);
    </script>
@stop