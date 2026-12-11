<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reservas';

    protected $fillable = [
        'habitacion_id',
        'huesped_id',
        'fecha_entrada',
        'fecha_salida',
        'total',
        'estado',
    ];

    public function habitacion()
    {
        return $this->belongsTo(Habitacion::class);
    }

    public function huesped()
    {
        return $this->belongsTo(Huesped::class);
    }
}