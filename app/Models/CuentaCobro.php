<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CuentaCobro extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cuentas_cobro';

    protected $fillable = [
        'contrato_id',
        'actividad_id',
        'contratista_id',
        'numero_cuenta',
        'nombre',
        'descripcion',
        'valor',
        'archivo_evidencia',
        'archivo_informe_cumplimiento',
        'estado',
        'motivo_rechazo',
        'supervisor_id',
        'fecha_aprobacion_supervisor',
        'fecha_rechazo_supervisor',
        'fecha_aprobacion_alcalde',
        'fecha_pago',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'fecha_aprobacion_supervisor' => 'datetime',
        'fecha_rechazo_supervisor' => 'datetime',
        'fecha_aprobacion_alcalde' => 'datetime',
        'fecha_pago' => 'datetime',
    ];

    // Relaciones
    public function contrato(): BelongsTo
    {
        return $this->belongsTo(Contrato::class);
    }

    public function actividad(): BelongsTo
    {
        return $this->belongsTo(Actividad::class);
    }

    public function contratista(): BelongsTo
    {
        return $this->belongsTo(User::class, 'contratista_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function ordenPago(): HasOne
    {
        return $this->hasOne(OrdenPago::class);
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
    public function scopePendientesSupervisor($query)
    {
        return $query->where('estado', 'pendiente_supervisor');
    }

    public function scopePendientesTesoreria($query)
    {
        return $query->where('estado', 'pendiente_tesoreria');
    }

    public function scopePendientesAlcalde($query)
    {
        return $query->where('estado', 'pendiente_alcalde');
    }

    public function scopeDelContratista($query, $contratistaId)
    {
        return $query->where('contratista_id', $contratistaId);
    }

    // Métodos auxiliares
    public static function generarNumeroCuenta(): string
    {
        $year = date('Y');
        $ultimaCuenta = self::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $numero = $ultimaCuenta ? intval(substr($ultimaCuenta->numero_cuenta, -3)) + 1 : 1;
        
        return sprintf('CC-%s-%03d', $year, $numero);
    }

    public function aprobarPorSupervisor($supervisorId, $archivoInformeCumplimiento): bool
    {
        $this->update([
            'estado' => 'aprobada_supervisor',
            'supervisor_id' => $supervisorId,
            'fecha_aprobacion_supervisor' => now(),
            'archivo_informe_cumplimiento' => $archivoInformeCumplimiento,
            'motivo_rechazo' => null,
        ]);

        $this->registrarHistorial('pendiente_supervisor', 'aprobada_supervisor', 'Cuenta de cobro aprobada por supervisor', $supervisorId);

        return true;
    }

    public function rechazarPorSupervisor($supervisorId, $motivo): bool
    {
        $this->update([
            'estado' => 'rechazada_supervisor',
            'supervisor_id' => $supervisorId,
            'fecha_rechazo_supervisor' => now(),
            'motivo_rechazo' => $motivo,
        ]);

        $this->registrarHistorial('pendiente_supervisor', 'rechazada_supervisor', $motivo, $supervisorId);

        return true;
    }

    public function enviarATesoreria(): bool
    {
        $this->update([
            'estado' => 'pendiente_tesoreria',
        ]);

        $this->registrarHistorial('aprobada_supervisor', 'pendiente_tesoreria', 'Enviada a tesorería', $this->supervisor_id);

        return true;
    }

    public function aprobarPorAlcalde($alcaldeId): bool
    {
        $this->update([
            'estado' => 'aprobada_alcalde',
            'fecha_aprobacion_alcalde' => now(),
        ]);

        $this->registrarHistorial('pendiente_alcalde', 'aprobada_alcalde', 'Cuenta de cobro aprobada por alcalde', $alcaldeId);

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

    public function marcarComoCuentaPorPagar(): bool
    {
        $this->update([
            'estado' => 'cuenta_por_pagar',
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