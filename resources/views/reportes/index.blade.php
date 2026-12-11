@extends('adminlte::page')

@section('title', 'Reportes de Caja e Ingresos - Hotel Divino')

@section('content_header')
    <h1>💰 Reportes de Caja, Ingresos y Ocupación</h1>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0">🔎 Filtrar por Rango de Fechas</h3>
        </div>
        <form action="{{ route('reportes.index') }}" method="GET">
            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-4 form-group mb-2">
                        <label>Fecha de Inicio</label>
                        <input type="date" name="fecha_inicio" value="{{ $fechaInicio }}" class="form-control" required>
                    </div>
                    <div class="col-md-4 form-group mb-2">
                        <label>Fecha de Fin</label>
                        <input type="date" name="fecha_fin" value="{{ $fechaFin }}" class="form-control" required>
                    </div>
                    <div class="col-md-4 form-group mb-2">
                        <button type="submit" class="btn btn-primary">📊 Generar Reporte</button>
                        <a href="{{ route('reportes.index') }}" class="btn btn-secondary">🔄 Mes Actual</a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-success text-white shadow-sm border-0">
                <div class="card-body">
                    <div class="small text-uppercase fw-bold">💵 Ingresos en el Rango</div>
                    <h3 class="mt-2 mb-0">S/ {{ number_format($totalIngresos, 2) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-info text-white shadow-sm border-0">
                <div class="card-body">
                    <div class="small text-uppercase fw-bold">📑 Reservas Registradas</div>
                    <h3 class="mt-2 mb-0">{{ $cantidadReservas }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-warning text-dark shadow-sm border-0">
                <div class="card-body">
                    <div class="small text-uppercase fw-bold">🏨 Ocupación Actual</div>
                    <h3 class="mt-2 mb-0">{{ $porcentajeOcupacion }}% ({{ $habitacionesOcupadas }}/{{ $totalHabitaciones }})</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white">
            <h3 class="card-title mb-0">📋 Detalle de Reservas ({{ $fechaInicio }} al {{ $fechaFin }})</h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Habitación</th>
                        <th>Huésped</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th>Estado</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservas as $reserva)
                        <tr>
                            <td>{{ $reserva->id }}</td>
                            <td><strong>Hab. {{ $reserva->habitacion->numero ?? '-' }}</strong></td>
                            <td>{{ ($reserva->huesped->apellidos ?? '') . ', ' . ($reserva->huesped->nombres ?? '') }}</td>
                            <td>{{ $reserva->fecha_entrada }}</td>
                            <td>{{ $reserva->fecha_salida }}</td>
                            <td>
                                @php
                                    $badge = match($reserva->estado) {
                                        'Activa' => 'bg-primary',
                                        'Finalizada' => 'bg-success',
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">{{ $reserva->estado }}</span>
                            </td>
                            <td class="text-end fw-bold">S/ {{ number_format($reserva->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No hay reservas en el rango de fechas seleccionado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop