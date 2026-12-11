<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use App\Models\Huesped;
use App\Models\Reserva;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservaController extends Controller
{
    public function index()
    {
        $reservas = Reserva::with(['habitacion', 'huesped'])
            ->orderByDesc('id')
            ->get();

        return view('reservas.index', compact('reservas'));
    }

    public function create()
    {
        $habitaciones = Habitacion::where('estado', 'Disponible')->orderBy('numero')->get();
        $huespedes = Huesped::orderBy('apellidos')->orderBy('nombres')->get();

        return view('reservas.create', compact('habitaciones', 'huespedes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'habitacion_id' => 'required|exists:habitaciones,id',
            'huesped_id' => 'required|exists:huespedes,id',
            'fecha_entrada' => 'required|date',
            'fecha_salida' => 'required|date|after:fecha_entrada',
            'pago_confirmado' => 'nullable|accepted',
        ], [
            'habitacion_id.required' => 'Selecciona una habitación disponible.',
            'huesped_id.required' => 'Selecciona un huésped.',
            'fecha_salida.after' => 'La fecha de salida debe ser posterior a la fecha de entrada.',
        ]);

        $habitacion = Habitacion::findOrFail($validated['habitacion_id']);

        if ($habitacion->estado !== 'Disponible') {
            return back()
                ->withErrors(['habitacion_id' => 'La habitación seleccionada ya no está disponible.'])
                ->withInput();
        }

        $entrada = Carbon::parse($validated['fecha_entrada']);
        $salida = Carbon::parse($validated['fecha_salida']);
        $noches = max(1, $entrada->diffInDays($salida));
        $total = $noches * $habitacion->precio;

        if ($total <= 0) {
            return back()
                ->withErrors(['habitacion_id' => 'El monto total de la estadía debe ser mayor a S/ 0.00.'])
                ->withInput();
        }

        DB::transaction(function () use ($validated, $habitacion, $total) {
            Reserva::create([
                'habitacion_id' => $habitacion->id,
                'huesped_id' => $validated['huesped_id'],
                'fecha_entrada' => $validated['fecha_entrada'],
                'fecha_salida' => $validated['fecha_salida'],
                'total' => $total,
                'estado' => 'Activa',
            ]);

            $habitacion->update(['estado' => 'Ocupada']);
        });

        return redirect()->route('reservas.index')
            ->with('success', "Reserva registrada y cobro validado ({$noches} noche(s) - Total: S/ " . number_format($total, 2) . ").");
    }

    public function edit(Reserva $reserva)
    {
        $habitaciones = Habitacion::orderBy('numero')->get();
        $huespedes = Huesped::orderBy('apellidos')->orderBy('nombres')->get();

        return view('reservas.edit', compact('reserva', 'habitaciones', 'huespedes'));
    }

    public function update(Request $request, Reserva $reserva)
    {
        $validated = $request->validate([
            'habitacion_id' => 'required|exists:habitaciones,id',
            'huesped_id' => 'required|exists:huespedes,id',
            'fecha_entrada' => 'required|date',
            'fecha_salida' => 'required|date|after:fecha_entrada',
            'estado' => 'required|in:Activa,Finalizada,Cancelada',
            'pago_completado' => 'nullable|boolean',
        ], [
            'fecha_salida.after' => 'La fecha de salida debe ser posterior a la fecha de entrada.',
        ]);

        $habitacionAnterior = $reserva->habitacion;
        $nuevaHabitacion = Habitacion::findOrFail($validated['habitacion_id']);

        if ($validated['estado'] === 'Activa') {
            $esMismaHabitacionOcupadaPorEstaReserva =
                $habitacionAnterior &&
                $habitacionAnterior->id === $nuevaHabitacion->id &&
                $reserva->estado === 'Activa';

            if (!$esMismaHabitacionOcupadaPorEstaReserva && $nuevaHabitacion->estado !== 'Disponible') {
                return back()
                    ->withErrors(['habitacion_id' => 'La habitación seleccionada no está disponible para una reserva activa.'])
                    ->withInput();
            }
        }

        $entrada = Carbon::parse($validated['fecha_entrada']);
        $salida = Carbon::parse($validated['fecha_salida']);
        $noches = max(1, $entrada->diffInDays($salida));
        $total = $noches * $nuevaHabitacion->precio;

        if ($validated['estado'] === 'Finalizada') {
            if ($total <= 0 || ($request->has('pago_completado') && !$request->boolean('pago_completado'))) {
                return back()
                    ->withErrors(['estado' => 'No se puede registrar la salida sin verificar el pago completado de la reserva.'])
                    ->withInput();
            }
        }

        DB::transaction(function () use ($reserva, $validated, $habitacionAnterior, $nuevaHabitacion, $total) {
            $reserva->update([
                'habitacion_id' => $nuevaHabitacion->id,
                'huesped_id' => $validated['huesped_id'],
                'fecha_entrada' => $validated['fecha_entrada'],
                'fecha_salida' => $validated['fecha_salida'],
                'total' => $total,
                'estado' => $validated['estado'],
            ]);

            if ($habitacionAnterior && $habitacionAnterior->id !== $nuevaHabitacion->id && $reserva->getOriginal('estado') === 'Activa') {
                $habitacionAnterior->update(['estado' => 'Disponible']);
            }

            if ($validated['estado'] === 'Activa') {
                $nuevaHabitacion->update(['estado' => 'Ocupada']);
            } elseif ($validated['estado'] === 'Finalizada') {
                $nuevaHabitacion->update(['estado' => 'Limpieza']);
            } elseif ($validated['estado'] === 'Cancelada') {
                $nuevaHabitacion->update(['estado' => 'Disponible']);
            }
        });

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva actualizada correctamente.');
    }

    public function checkout(Request $request, Reserva $reserva)
    {
        if ($reserva->estado !== 'Activa') {
            return redirect()->route('reservas.index')
                ->withErrors(['error' => 'Solo se puede registrar la salida de una reserva activa.']);
        }

        if ($reserva->total <= 0 || ($request->has('pago_completado') && !$request->boolean('pago_completado'))) {
            return redirect()->route('reservas.index')
                ->withErrors(['error' => 'Debe verificarse que el pago esté completado antes de registrar la salida.']);
        }

        DB::transaction(function () use ($reserva) {
            $fechaSalidaReal = Carbon::today()->toDateString();
            $fechaSalidaFinal = $fechaSalidaReal > $reserva->fecha_entrada
                ? $fechaSalidaReal
                : $reserva->fecha_salida;

            $reserva->update([
                'fecha_salida' => $fechaSalidaFinal,
                'estado' => 'Finalizada',
            ]);

            if ($reserva->habitacion) {
                $reserva->habitacion->update(['estado' => 'Limpieza']);
            }
        });

        return redirect()->route('reservas.index')
            ->with('success', 'Salida registrada y cobro verificado. La habitación pasó a estado Limpieza.');
    }

    public function destroy(Reserva $reserva)
    {
        if ($reserva->estado === 'Finalizada') {
            return redirect()->route('reservas.index')
                ->withErrors(['error' => 'No se puede eliminar una reserva ya finalizada.']);
        }

        DB::transaction(function () use ($reserva) {
            if ($reserva->estado === 'Activa' && $reserva->habitacion) {
                $reserva->habitacion->update(['estado' => 'Disponible']);
            }

            $reserva->delete();
        });

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva eliminada correctamente.');
    }
}