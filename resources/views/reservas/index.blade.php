@extends('adminlte::page')

@section('title', 'Reservas - Hotel Divino')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Gestión de Reservas</h1>
        <a href="{{ route('reservas.create') }}" class="btn btn-primary">
            + Nueva Reserva
        </a>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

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

    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Habitación</th>
                        <th>Huésped (DNI)</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservas as $reserva)
                        <tr>
                            <td>{{ $reserva->id }}</td>
                            <td>
                                <strong>Hab. {{ $reserva->habitacion->numero }}</strong>
                                <small class="text-muted">({{ $reserva->habitacion->tipo }})</small>
                            </td>
                            <td>
                                {{ $reserva->huesped->apellidos }}, {{ $reserva->huesped->nombres }}
                                <br><small class="text-muted">DNI: {{ $reserva->huesped->dni }}</small>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($reserva->fecha_entrada)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($reserva->fecha_salida)->format('d/m/Y') }}</td>
                            <td><strong>S/ {{ number_format($reserva->total, 2) }}</strong></td>
                            <td>
                                @php
                                    $badge = match($reserva->estado) {
                                        'Activa' => 'bg-primary',
                                        'Finalizada' => 'bg-success',
                                        'Cancelada' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">{{ $reserva->estado }}</span>
                            </td>
                            <td class="text-end">
                                @if ($reserva->estado === 'Activa')
                                    <form action="{{ route('reservas.checkout', $reserva) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Confirmar pago completado y registrar la salida de la Hab. {{ $reserva->habitacion->numero }}?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">
                                            Check-out
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('reservas.edit', $reserva) }}" class="btn btn-sm btn-warning">
                                    Gestionar
                                </a>
                                <form action="{{ route('reservas.destroy', $reserva) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar esta reserva?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No hay reservas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop