@extends('adminlte::page')

@section('title', 'Habitaciones - Hotel Divino')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h1 class="m-0 fw-bold text-dark">🏨 Gestión de Habitaciones</h1>
            <small class="text-muted">Catálogo, tarifas y estados operativos del Hotel Divino</small>
        </div>
        <a href="{{ route('habitaciones.create') }}" class="btn btn-primary fw-semibold">
            + Nueva Habitación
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

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">📋 Listado de Habitaciones</h3>
            <span class="badge bg-light text-dark">Total: {{ $habitaciones->count() }}</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>N° Habitación</th>
                        <th>Tipo</th>
                        <th>Precio / Noche</th>
                        <th>Estado</th>
                        <th>Descripción</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($habitaciones as $hab)
                        <tr>
                            <td><strong>🚪 Hab. {{ $hab->numero }}</strong></td>
                            <td>{{ $hab->tipo }}</td>
                            <td><strong>S/ {{ number_format($hab->precio, 2) }}</strong></td>
                            <td>
                                @php
                                    $badge = match($hab->estado) {
                                        'Disponible' => 'bg-success',
                                        'Ocupada' => 'bg-danger',
                                        'Limpieza' => 'bg-warning text-dark',
                                        'Mantenimiento' => 'bg-secondary',
                                        default => 'bg-info text-dark',
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">{{ $hab->estado }}</span>
                            </td>
                            <td>
                                <span class="text-muted">{{ $hab->descripcion ?? '-' }}</span>
                            </td>
                            <td class="text-end">
                                @if (in_array($hab->estado, ['Limpieza', 'Mantenimiento']))
                                    <a href="{{ route('limpieza.index') }}" class="btn btn-sm btn-info text-white">
                                        🧹 Habilitar
                                    </a>
                                @endif
                                <a href="{{ route('habitaciones.edit', $hab) }}" class="btn btn-sm btn-warning">
                                    ✏️ Editar
                                </a>
                                <form action="{{ route('habitaciones.destroy', $hab) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar esta habitación?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        🗑️ Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No hay habitaciones registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop