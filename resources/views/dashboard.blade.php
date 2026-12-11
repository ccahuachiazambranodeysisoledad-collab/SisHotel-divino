@extends('adminlte::page')

@section('title', 'Dashboard - Hotel Divino')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h1 class="m-0 fw-bold text-dark">Panel Principal — Hotel Divino</h1>
            <small class="text-muted">Control operativo de habitaciones, reservas y limpieza</small>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm px-3">
                Cerrar sesión
            </button>
        </form>
    </div>
@stop

@section('content')
    <style>
        .hotel-hero {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #f8fafc;
            border-radius: 12px;
            border-left: 5px solid #d4af37;
        }
        .hotel-role-badge {
            background-color: rgba(212, 175, 55, 0.18);
            color: #f3d26b;
            border: 1px solid rgba(212, 175, 55, 0.45);
            font-weight: 600;
            letter-spacing: 0.4px;
        }
        .kpi-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.1);
        }
        .kpi-number {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.1;
        }
    </style>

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

    {{-- Banner de bienvenida --}}
    <div class="hotel-hero p-4 mb-4 shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="badge hotel-role-badge px-3 py-2 mb-2 rounded-pill">
                Rol activo: {{ strtoupper(auth()->user()->role) }}
            </span>
            <h4 class="mb-1 fw-bold">¡Bienvenido, {{ auth()->user()->name }}!</h4>
            <p class="mb-0 text-light opacity-75">
                Gestiona la disponibilidad diaria y el estado de las habitaciones de Hotel Divino.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if (in_array(auth()->user()->role, ['admin', 'recepcionista']))
                <a href="{{ route('reservas.create') }}" class="btn btn-warning text-dark fw-semibold">
                    + Nueva Reserva
                </a>
            @endif
            <a href="{{ route('limpieza.index') }}" class="btn btn-light text-dark fw-semibold">
                Ver Limpieza
            </a>
        </div>
    </div>

    {{-- Tarjetas de indicadores clave --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card kpi-card h-100 border-top border-4 border-success">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold mb-1">Habitaciones Disponibles</div>
                    <div class="kpi-number text-success">{{ $disponibles }}</div>
                    <div class="mt-2">
                        <a href="{{ route('habitaciones.index') }}" class="small text-decoration-none text-success fw-semibold">
                            Ver habitaciones →
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card kpi-card h-100 border-top border-4 border-danger">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold mb-1">Habitaciones Ocupadas</div>
                    <div class="kpi-number text-danger">{{ $ocupadas }}</div>
                    <div class="mt-2">
                        <a href="{{ route('reservas.index') }}" class="small text-decoration-none text-danger fw-semibold">
                            Ver ocupación →
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card kpi-card h-100 border-top border-4 border-warning">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold mb-1">En Limpieza</div>
                    <div class="kpi-number text-warning">{{ $limpieza }}</div>
                    <div class="mt-2">
                        <a href="{{ route('limpieza.index') }}" class="small text-decoration-none text-dark fw-semibold">
                            Ir a limpieza →
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card kpi-card h-100 border-top border-4 border-primary">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold mb-1">Reservas Activas</div>
                    <div class="kpi-number text-primary">{{ $reservasActivas }}</div>
                    <div class="mt-2">
                        <a href="{{ route('reservas.index') }}" class="small text-decoration-none text-primary fw-semibold">
                            Gestionar reservas →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Últimas reservas para admin y recepcionista --}}
    @if (in_array(auth()->user()->role, ['admin', 'recepcionista']))
        <div class="card kpi-card">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold text-dark">Reservas Recientes</h5>
                <a href="{{ route('reservas.index') }}" class="btn btn-sm btn-outline-primary">Ver todas</a>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Habitación</th>
                            <th>Huésped</th>
                            <th>Entrada</th>
                            <th>Salida</th>
                            <th>Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reservasRecientes as $res)
                            <tr>
                                <td><strong>Hab. {{ $res->habitacion->numero }}</strong></td>
                                <td>{{ $res->huesped->apellidos }}, {{ $res->huesped->nombres }}</td>
                                <td>{{ \Carbon\Carbon::parse($res->fecha_entrada)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($res->fecha_salida)->format('d/m/Y') }}</td>
                                <td><strong>S/ {{ number_format($res->total, 2) }}</strong></td>
                                <td>
                                    @php
                                        $badge = match($res->estado) {
                                            'Activa' => 'bg-primary',
                                            'Finalizada' => 'bg-success',
                                            'Cancelada' => 'bg-danger',
                                            default => 'bg-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $badge }}">{{ $res->estado }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Aún no hay reservas registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@stop