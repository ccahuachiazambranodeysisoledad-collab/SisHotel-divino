@extends('adminlte::page')

@section('title', 'Limpieza y Habilitación - Hotel Divino')

@section('content_header')
    <h1>🧹 Control de Limpieza y Habilitación de Habitaciones</h1>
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
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0">📋 Prioridad de Atención (Limpieza primero)</h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>N° Habitación</th>
                        <th>Tipo</th>
                        <th>Estado Actual</th>
                        <th>Observación de Tarea</th>
                        <th class="text-end">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($habitaciones as $hab)
                        <tr class="{{ $hab->estado === 'Limpieza' ? 'table-warning' : '' }}">
                            <td><strong>🚪 Hab. {{ $hab->numero }}</strong></td>
                            <td>{{ $hab->tipo }}</td>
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
                                @if (in_array($hab->estado, ['Limpieza', 'Mantenimiento']))
                                    <input
                                        type="text"
                                        name="observacion"
                                        form="form-limpieza-{{ $hab->id }}"
                                        class="form-control form-control-sm"
                                        placeholder="Ej. Cambio de sábanas, baño desinfectado...">
                                @else
                                    <span class="text-muted small">{{ $hab->descripcion ?: 'Sin observaciones' }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if (in_array($hab->estado, ['Limpieza', 'Mantenimiento']))
                                    <form
                                        id="form-limpieza-{{ $hab->id }}"
                                        action="{{ route('limpieza.marcarDisponible', $hab) }}"
                                        method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">
                                            ✅ Marcar Disponible
                                        </button>
                                    </form>
                                @elseif ($hab->estado === 'Ocupada')
                                    <span class="badge bg-danger">🔒 Ocupada actualmente</span>
                                @else
                                    <span class="badge bg-success">✨ Lista para recibir huéspedes</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No hay habitaciones registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop