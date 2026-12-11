<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HabitacionController;
use App\Http\Controllers\HuespedController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\UsuarioController;
use App\Models\Habitacion;
use App\Models\Reserva;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    $dashboardHandler = function () {
        $disponibles = Habitacion::where('estado', 'Disponible')->count();
        $ocupadas = Habitacion::where('estado', 'Ocupada')->count();
        $limpieza = Habitacion::where('estado', 'Limpieza')->count();
        $reservasActivas = Reserva::where('estado', 'Activa')->count();
        $reservasRecientes = Reserva::with(['habitacion', 'huesped'])
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'disponibles',
            'ocupadas',
            'limpieza',
            'reservasActivas',
            'reservasRecientes'
        ));
    };

    Route::get('/', $dashboardHandler)->name('dashboard');
    Route::get('/dashboard', $dashboardHandler);

    Route::middleware('role:admin,recepcionista')->group(function () {
        Route::resource('habitaciones', HabitacionController::class);
        Route::resource('huespedes', HuespedController::class);
        Route::resource('reservas', ReservaController::class);
        Route::patch('/reservas/{reserva}/checkout', [ReservaController::class, 'checkout'])->name('reservas.checkout');
    });

    Route::middleware('role:admin,recepcionista,limpieza')->group(function () {
        Route::get('/limpieza', [HabitacionController::class, 'limpieza'])->name('limpieza.index');
        Route::patch('/limpieza/{habitacion}/disponible', [HabitacionController::class, 'marcarDisponible'])->name('limpieza.marcarDisponible');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('usuarios', UsuarioController::class);
        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    });
});