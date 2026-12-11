<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use App\Models\Reserva;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ], [
            'fecha_fin.after_or_equal' => 'La fecha de fin debe ser igual o posterior a la fecha de inicio.',
        ]);

        $fechaInicio = $validated['fecha_inicio'] ?? Carbon::now()->startOfMonth()->toDateString();
        $fechaFin = $validated['fecha_fin'] ?? Carbon::now()->endOfMonth()->toDateString();

        $reservas = Reserva::with(['habitacion', 'huesped'])
            ->where('estado', '!=', 'Cancelada')
            ->whereBetween('fecha_entrada', [$fechaInicio, $fechaFin])
            ->orderByDesc('fecha_entrada')
            ->orderByDesc('id')
            ->get();

        $totalIngresos = $reservas->sum('total');
        $cantidadReservas = $reservas->count();

        $totalHabitaciones = Habitacion::count();
        $habitacionesOcupadas = Habitacion::where('estado', 'Ocupada')->count();
        $habitacionesLimpieza = Habitacion::where('estado', 'Limpieza')->count();
        $habitacionesDisponibles = Habitacion::where('estado', 'Disponible')->count();

        $porcentajeOcupacion = $totalHabitaciones > 0
            ? round(($habitacionesOcupadas / $totalHabitaciones) * 100, 1)
            : 0;

        return view('reportes.index', compact(
            'reservas',
            'fechaInicio',
            'fechaFin',
            'totalIngresos',
            'cantidadReservas',
            'totalHabitaciones',
            'habitacionesOcupadas',
            'habitacionesLimpieza',
            'habitacionesDisponibles',
            'porcentajeOcupacion'
        ));
    }
}