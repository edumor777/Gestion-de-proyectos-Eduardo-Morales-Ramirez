<?php

/**
 * Autor: Eduardo Morales Ramírez (Desarrollador Backend)
 * Módulo: Ventas (CU-03) · Tarea 6.2, Plan 03
 * Proyecto: Sistema Web para Farmacia y Consultorio "Vida"
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Modelo mínimo de receta para el punto de venta.
// No contiene datos clínicos ni relación con consultas.
class Receta extends Model
{
    protected $table      = 'receta';
    public    $timestamps = false;

    protected $fillable = [
        'venta_id',
        'folio',
        'indicaciones',
        'fecha',
        'estado',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    // Venta en la que se surtió esta receta.
    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }

    // Genera un folio único con formato REC-YYYYMMDD-XXXX.
    public static function generarFolio(): string
    {
        $fecha  = now()->format('Ymd');
        $ultimo = self::whereDate('fecha', now()->toDateString())->count();

        return 'REC-' . $fecha . '-' . str_pad($ultimo + 1, 4, '0', STR_PAD_LEFT);
    }
}
