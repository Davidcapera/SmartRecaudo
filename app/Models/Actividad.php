<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Actividad extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'actividades';

    protected $fillable = [
        'contrato_id',
        'nombre',
        'descripcion',
        'fecha_limite',
        'estado',
        'archivo_evidencia',
        'observaciones_supervisor',
        'creado_por',
        'fecha_completada',
        'fecha_aprobada',
        'fecha_rechazada',
    ];

    protected $casts = [
        'fecha_limite' => 'date',
        'fecha_completada' => 'datetime',
        'fecha_aprobada' => 'datetime',
        'fecha_rechazada' => 'datetime',
    ];

    // Relaciones
    public function contrato(): BelongsTo
    {
        return $this->belongsTo(Contrato::class);
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function cuentaCobro(): HasOne
    {
        return $this->hasOne(CuentaCobro::class);
    }

    // Scopes
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopePendientesValidacion($query)
    {
        return $query->where('estado', 'completada_pendiente_validacion');
    }

    public function scopeAprobadas($query)
    {
        return $query->where('estado', 'aprobada');
    }

    public function scopeDelContrato($query, $contratoId)
    {
        return $query->where('contrato_id', $contratoId);
    }

    // Métodos auxiliares
    public function cargarEvidencia($archivoPath): bool
    {
        $this->update([
            'archivo_evidencia' => $archivoPath,
            'estado' => 'completada_pendiente_validacion',
            'fecha_completada' => now(),
        ]);

        $this->registrarHistorial($this->estado, 'completada_pendiente_validacion', 'Evidencia cargada por contratista', $this->contrato->contratista_id);

        return true;
    }

    public function aprobar($supervisorId, $observaciones = null): bool
    {
        $this->update([
            'estado' => 'aprobada',
            'fecha_aprobada' => now(),
            'observaciones_supervisor' => $observaciones,
        ]);

        $this->registrarHistorial('completada_pendiente_validacion', 'aprobada', $observaciones ?? 'Actividad aprobada', $supervisorId);

        return true;
    }

    public function rechazar($supervisorId, $observaciones): bool
    {
        $this->update([
            'estado' => 'rechazada',
            'fecha_rechazada' => now(),
            'observaciones_supervisor' => $observaciones,
        ]);

        $this->registrarHistorial('completada_pendiente_validacion', 'rechazada', $observaciones, $supervisorId);

        return true;
    }

    public function puedeGenerarCuentaCobro(): bool
    {
        return $this->estado === 'aprobada' && !$this->cuentaCobro()->exists();
    }

    public function estaVencida(): bool
    {
        return $this->fecha_limite && $this->fecha_limite->isPast() && $this->estado !== 'aprobada';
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