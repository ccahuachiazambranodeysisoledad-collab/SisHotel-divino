<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HabitacionController extends Controller
{
    public function index()
    {
        $habitaciones = Habitacion::orderBy('numero')->get();
        return view('habitaciones.index', compact('habitaciones'));
    }

    public function create()
    {
        return view('habitaciones.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero' => 'required|string|max:20|unique:habitaciones,numero',
            'tipo' => 'required|string|max:50',
            'precio' => 'required|numeric|min:0',
            'estado' => 'required|in:Disponible,Ocupada,Limpieza,Mantenimiento',
            'descripcion' => 'nullable|string',
        ]);

        Habitacion::create($validated);

        return redirect()->route('habitaciones.index')
            ->with('success', 'Habitación registrada correctamente.');
    }

    public function edit(Habitacion $habitacione)
    {
        return view('habitaciones.edit', ['habitacion' => $habitacione]);
    }

    public function update(Request $request, Habitacion $habitacione)
    {
        $validated = $request->validate([
            'numero' => 'required|string|max:20|unique:habitaciones,numero,' . $habitacione->id,
            'tipo' => 'required|string|max:50',
            'precio' => 'required|numeric|min:0',
            'estado' => 'required|in:Disponible,Ocupada,Limpieza,Mantenimiento',
            'descripcion' => 'nullable|string',
        ]);

        if ($habitacione->estado === 'Ocupada' && $validated['estado'] !== 'Ocupada') {
            return back()->withErrors([
                'estado' => 'No se puede cambiar el estado de una habitación Ocupada directamente desde aquí. Realice primero el registro de salida.',
            ])->withInput();
        }

        $habitacione->update($validated);

        return redirect()->route('habitaciones.index')
            ->with('success', 'Habitación actualizada correctamente.');
    }

    public function destroy(Habitacion $habitacione)
    {
        if ($habitacione->estado === 'Ocupada' || Reserva::where('habitacion_id', $habitacione->id)->exists()) {
            return redirect()->route('habitaciones.index')
                ->withErrors([
                    'error' => 'No se puede eliminar una habitación ocupada o con historial de reservas.',
                ]);
        }

        $habitacione->delete();

        return redirect()->route('habitaciones.index')
            ->with('success', 'Habitación eliminada correctamente.');
    }

    public function limpieza()
    {
        $habitaciones = Habitacion::orderByRaw("CASE WHEN estado = 'Limpieza' THEN 0 WHEN estado = 'Mantenimiento' THEN 1 ELSE 2 END")
            ->orderBy('numero')
            ->get();

        return view('limpieza.index', compact('habitaciones'));
    }

    public function marcarDisponible(Request $request, Habitacion $habitacion)
    {
        $validated = $request->validate([
            'observacion' => 'nullable|string|max:255',
        ]);

        if ($habitacion->estado === 'Ocupada') {
            return redirect()->route('limpieza.index')
                ->withErrors(['error' => "No se puede habilitar la habitación {$habitacion->numero} porque está Ocupada."]);
        }

        if ($habitacion->estado === 'Disponible') {
            return redirect()->route('limpieza.index')
                ->with('success', "La habitación {$habitacion->numero} ya se encuentra Disponible.");
        }

        DB::transaction(function () use ($habitacion, $validated) {
            $datosActualizar = ['estado' => 'Disponible'];

            if (!empty($validated['observacion'])) {
                $notaLimpieza = '[' . now()->format('d/m/Y H:i') . ' - Limpieza]: ' . $validated['observacion'];
                $datosActualizar['descripcion'] = $habitacion->descripcion
                    ? $habitacion->descripcion . ' | ' . $notaLimpieza
                    : $notaLimpieza;
            }

            $habitacion->update($datosActualizar);
        });

        $mensaje = "La habitación {$habitacion->numero} fue habilitada y ahora está Disponible.";
        if (!empty($validated['observacion'])) {
            $mensaje .= " Observación: {$validated['observacion']}.";
        }

        return redirect()->route('limpieza.index')
            ->with('success', $mensaje);
    }
}