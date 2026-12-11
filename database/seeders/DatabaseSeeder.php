<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Habitacion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@hoteldivino.test',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Recepcionista',
            'email' => 'recepcion@hoteldivino.test',
            'password' => Hash::make('12345678'),
            'role' => 'recepcionista',
        ]);

        User::create([
            'name' => 'Personal Limpieza',
            'email' => 'limpieza@hoteldivino.test',
            'password' => Hash::make('12345678'),
            'role' => 'limpieza',
        ]);

        Habitacion::create(['numero' => '101', 'tipo' => 'Simple', 'precio' => 80.00, 'estado' => 'Disponible']);
        Habitacion::create(['numero' => '102', 'tipo' => 'Matrimonial', 'precio' => 120.00, 'estado' => 'Limpieza']);
        Habitacion::create(['numero' => '201', 'tipo' => 'Suite', 'precio' => 200.00, 'estado' => 'Ocupada']);
    }
}