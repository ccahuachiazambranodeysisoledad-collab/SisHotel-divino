@extends('adminlte::page')

@section('title', 'Huéspedes - Hotel Divino')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h1 class="m-0">Gestión de Huéspedes</h1>
            <small class="text-muted">Registro y consulta de clientes atendidos en recepción</small>
        </div>
        <a href="{{ route('huespedes.create') }}" class="btn btn-primary fw-semibold">
            + Nuevo Huésped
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
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h3 class="card-title mb-0 fw-semibold">Listado de Huéspedes</h3>
            <span class="badge bg-light text-dark border">Total: {{ $huespedes->count() }}</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>DNI</th>
                        <th>Apellidos y Nombres</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($huespedes as $huesped)
                        <tr>
                            <td><strong>{{ $huesped->dni }}</strong></td>
                            <td>{{ $huesped->apellidos }}, {{ $huesped->nombres }}</td>
                            <td>{{ $huesped->telefono ?? '-' }}</td>
                            <td>{{ $huesped->email ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('huespedes.edit', $huesped) }}" class="btn btn-sm btn-warning">
                                    Editar
                                </a>
                                <form action="{{ route('huespedes.destroy', $huesped) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este huésped?')">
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
                            <td colspan="5" class="text-center text-muted py-4">No hay huéspedes registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop