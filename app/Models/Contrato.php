<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contrato extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'contratista_id',
        'nombre',
        'valor',
        'descripcion',
        'archivo_contrato',
        'estado',
        'motivo_rechazo',
        'supervisor_id',
        'fecha_aprobacion',
        'fecha_rechazo',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'fecha_aprobacion' => 'datetime',
        'fecha_rechazo' => 'datetime',
    ];

    // Relaciones
    public function contratista(): BelongsTo
    {
        return $this->belongsTo(User::class, 'contratista_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function actividades(): HasMany
    {
        return $this->hasMany(Actividad::class);
    }

    public function cuentasCobro(): HasMany
    {
        return $this->hasMany(CuentaCobro::class);
    }

    // Scopes útiles
    public function scopePendientesAprobacion($query)
    {
        return $query->where('estado', 'pendiente_aprobacion');
    }

    public function scopeAprobados($query)
    {
        return $query->whereIn('estado', ['aprobado', 'en_ejecucion']);
    }

    public function scopeDelContratista($query, $contratistaId)
    {
        return $query->where('contratista_id', $contratistaId);
    }

    // Métodos auxiliares
    public function aprobar($supervisorId): bool
    {
        $this->update([
            'estado' => 'aprobado',
            'supervisor_id' => $supervisorId,
            'fecha_aprobacion' => now(),
            'motivo_rechazo' => null,
        ]);

        $this->registrarHistorial('pendiente_aprobacion', 'aprobado', 'Contrato aprobado', $supervisorId);
        
        return true;
    }

    public function rechazar($supervisorId, $motivo): bool
    {
        $this->update([
            'estado' => 'rechazado',
            'supervisor_id' => $supervisorId,
            'fecha_rechazo' => now(),
            'motivo_rechazo' => $motivo,
        ]);

        $this->registrarHistorial('pendiente_aprobacion', 'rechazado', $motivo, $supervisorId);
        
        return true;
    }

    public function estaAprobado(): bool
    {
        return in_array($this->estado, ['aprobado', 'en_ejecucion']);
    }

    public function puedeCrearActividades(): bool
    {
        return $this->estado === 'aprobado' || $this->estado === 'en_ejecucion';
    }

    private function registrarHistorial($estadoAnterior, $estadoNuevo, $observaciones, $usuarioId)
    {
        HistorialEstado::create([
            'modelo_tipo' => self::class,
            'modelo_id' => $this->id,
            'estado_anterior' => $estadoAnterior,
            'estado_nuevo' => $estadoNuevo,
            'observaciones' => $observaciones,
            'usuario_id' => $usuarioId,
        ]);
    }
}