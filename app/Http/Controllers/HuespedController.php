<?php

namespace App\Http\Controllers;

use App\Models\Huesped;
use App\Models\Reserva;
use Illuminate\Http\Request;

class HuespedController extends Controller
{
    public function index()
    {
        $huespedes = Huesped::orderBy('apellidos')->orderBy('nombres')->get();
        return view('huespedes.index', compact('huespedes'));
    }

    public function create()
    {
        return view('huespedes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'dni' => 'required|digits:8|unique:huespedes,dni',
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'telefono' => 'nullable|digits_between:6,15',
            'email' => 'nullable|email|max:150',
        ], [
            'dni.required' => 'El DNI es obligatorio.',
            'dni.digits' => 'El DNI debe tener exactamente 8 dígitos numéricos.',
            'dni.unique' => 'Este número de DNI ya se encuentra registrado.',
            'telefono.digits_between' => 'El teléfono debe contener solo números (entre 6 y 15 dígitos).',
        ]);

        Huesped::create($validated);

        return redirect()->route('huespedes.index')
            ->with('success', 'Huésped registrado correctamente.');
    }

    public function edit(Huesped $huespede)
    {
        return view('huespedes.edit', ['huesped' => $huespede]);
    }

    public function update(Request $request, Huesped $huespede)
    {
        $validated = $request->validate([
            'dni' => 'required|digits:8|unique:huespedes,dni,' . $huespede->id,
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'telefono' => 'nullable|digits_between:6,15',
            'email' => 'nullable|email|max:150',
        ], [
            'dni.required' => 'El DNI es obligatorio.',
            'dni.digits' => 'El DNI debe tener exactamente 8 dígitos numéricos.',
            'dni.unique' => 'Este número de DNI ya pertenece a otro huésped.',
            'telefono.digits_between' => 'El teléfono debe contener solo números (entre 6 y 15 dígitos).',
        ]);

        $huespede->update($validated);

        return redirect()->route('huespedes.index')
            ->with('success', 'Huésped actualizado correctamente.');
    }

    public function destroy(Huesped $huespede)
    {
        if (Reserva::where('huesped_id', $huespede->id)->exists()) {
            return redirect()->route('huespedes.index')
                ->withErrors([
                    'error' => 'No se puede eliminar un huésped que tiene reservas registradas.',
                ]);
        }

        $huespede->delete();

        return redirect()->route('huespedes.index')
            ->with('success', 'Huésped eliminado correctamente.');
    }
}