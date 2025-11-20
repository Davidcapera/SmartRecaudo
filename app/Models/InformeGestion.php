<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformeGestion extends Model
{
    use HasFactory;

    protected $table = 'informes_gestion';

   protected $fillable = [
    'contrato_id',
    'contratista_id',
    'actividad_id',
    'descripcion',
    'nombre_archivo',   // 🔹 agregado
    'ruta_archivo',     // 🔹 agregado
    'disco',            // 🔹 agregado
    'estado',
    'observaciones_supervisor'
    ];


    /** Relación: el informe pertenece a un contrato */
    public function contrato()
    {
        return $this->belongsTo(Contrato::class, 'contrato_id');
    }

    /** Relación: el informe pertenece a un contratista */
    public function contratista()
    {
        return $this->belongsTo(User::class, 'contratista_id');
    }

    /** Relación: el informe pertenece a una actividad */
    public function actividad()
    {
        return $this->belongsTo(Actividad::class, 'actividad_id');
    }

    /** Relación: el informe puede tener varias validaciones del supervisor */
    public function validaciones()
    {
        return $this->hasMany(ValidacionInforme::class, 'informe_id');
    }
}
