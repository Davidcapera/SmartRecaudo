<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ValidacionInforme extends Model
{
    use HasFactory;

    protected $table = 'validaciones_informe';

    protected $fillable = [
        'informe_id',
        'supervisor_id',
        'estado',
        'observaciones',
        'fecha_validacion',
    ];

    protected $casts = [
        'fecha_validacion' => 'datetime',
    ];

    /**
     * Relación: la validación pertenece a un informe
     */
    public function informe()
    {
        return $this->belongsTo(InformeGestion::class, 'informe_id');
    }

    /**
     * Relación: la validación pertenece a un supervisor
     */
    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }
}
