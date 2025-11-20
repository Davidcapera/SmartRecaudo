<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistorialEstado extends Model
{
    use HasFactory;

    protected $table = 'historial_estados';

    protected $fillable = [
        'modelo_tipo',
        'modelo_id',
        'estado_anterior',
        'estado_nuevo',
        'observaciones',
        'usuario_id',
    ];

    // Relaciones
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relación polimórfica al modelo
    public function modelo()
    {
        return $this->morphTo('modelo', 'modelo_tipo', 'modelo_id');
    }

    // Scopes
    public function scopeDelModelo($query, $modeloTipo, $modeloId)
    {
        return $query->where('modelo_tipo', $modeloTipo)
                     ->where('modelo_id', $modeloId);
    }

    public function scopeRecientes($query, $limite = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limite);
    }

    // Métodos auxiliares
    public static function obtenerHistorial($modeloTipo, $modeloId)
    {
        return self::delModelo($modeloTipo, $modeloId)
            ->with('usuario:id,nombre,apellido,email')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getNombreUsuarioAttribute(): string
    {
        return $this->usuario ? $this->usuario->nombre . ' ' . $this->usuario->apellido : 'Sistema';
    }

    public function getDescripcionCambioAttribute(): string
    {
        $descripcion = '';
        
        if ($this->estado_anterior) {
            $descripcion .= ucfirst(str_replace('_', ' ', $this->estado_anterior));
            $descripcion .= ' → ';
        }
        
        $descripcion .= ucfirst(str_replace('_', ' ', $this->estado_nuevo));
        
        return $descripcion;
    }
}