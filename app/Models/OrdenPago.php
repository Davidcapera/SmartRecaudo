<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrdenPago extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ordenes_pago';

    protected $fillable = [
        'cuenta_cobro_id',
        'numero_orden',
        'valor',
        'concepto',
        'estado',
        'creado_por',
        'alcalde_id',
        'tiene_fondos',
        'observaciones',
        'fecha_aprobacion_alcalde',
        'fecha_validacion_fondos',
        'fecha_pago',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'tiene_fondos' => 'boolean',
        'fecha_aprobacion_alcalde' => 'datetime',
        'fecha_validacion_fondos' => 'datetime',
        'fecha_pago' => 'datetime',
    ];

    // Relaciones
    public function cuentaCobro(): BelongsTo
    {
        return $this->belongsTo(CuentaCobro::class);
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function alcalde(): BelongsTo
    {
        return $this->belongsTo(User::class, 'alcalde_id');
    }

    public function pago(): HasOne
    {
        return $this->hasOne(Pago::class);
    }

    public function cuentaPorPagar(): HasOne
    {
        return $this->hasOne(CuentaPorPagar::class);
    }

    // Scopes
    public function scopePendientesAlcalde($query)
    {
        return $query->where('estado', 'pendiente_alcalde');
    }

    public function scopeAprobadasAlcalde($query)
    {
        return $query->where('estado', 'aprobada_alcalde');
    }

    public function scopeValidandoFondos($query)
    {
        return $query->where('estado', 'validando_fondos');
    }

    // Métodos auxiliares
    public static function generarNumeroOrden(): string
    {
        $year = date('Y');
        $ultimaOrden = self::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $numero = $ultimaOrden ? intval(substr($ultimaOrden->numero_orden, -3)) + 1 : 1;
        
        return sprintf('OP-%s-%03d', $year, $numero);
    }

    public function aprobarPorAlcalde($alcaldeId): bool
    {
        $this->update([
            'estado' => 'aprobada_alcalde',
            'alcalde_id' => $alcaldeId,
            'fecha_aprobacion_alcalde' => now(),
        ]);

        $this->registrarHistorial('pendiente_alcalde', 'aprobada_alcalde', 'Orden de pago aprobada por alcalde', $alcaldeId);

        // Actualizar cuenta de cobro
        $this->cuentaCobro->update(['estado' => 'aprobada_alcalde']);

        return true;
    }

    public function rechazarPorAlcalde($alcaldeId, $observaciones): bool
    {
        $this->update([
            'estado' => 'rechazada_alcalde',
            'alcalde_id' => $alcaldeId,
            'observaciones' => $observaciones,
        ]);

        $this->registrarHistorial('pendiente_alcalde', 'rechazada_alcalde', $observaciones, $alcaldeId);

        return true;
    }

    public function validarFondos($tieneFondos, $tesoreriaId, $observaciones = null): bool
    {
        $nuevoEstado = $tieneFondos ? 'fondos_disponibles' : 'sin_fondos';

        $this->update([
            'estado' => 'validando_fondos',
            'tiene_fondos' => $tieneFondos,
            'fecha_validacion_fondos' => now(),
            'observaciones' => $observaciones,
        ]);

        $this->update(['estado' => $nuevoEstado]);

        $mensaje = $tieneFondos ? 'Fondos disponibles validados' : 'Sin fondos disponibles';
        $this->registrarHistorial('aprobada_alcalde', $nuevoEstado, $mensaje . ($observaciones ? ': ' . $observaciones : ''), $tesoreriaId);

        return true;
    }

    public function marcarComoPagada(): bool
    {
        $this->update([
            'estado' => 'pagada',
            'fecha_pago' => now(),
        ]);

        return true;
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