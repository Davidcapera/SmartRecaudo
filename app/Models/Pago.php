<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'orden_pago_id',
        'cuenta_cobro_id',
        'numero_comprobante',
        'valor_pagado',
        'metodo_pago',
        'archivo_comprobante',
        'observaciones',
        'fecha_pago',
        'procesado_por',
    ];

    protected $casts = [
        'valor_pagado' => 'decimal:2',
        'fecha_pago' => 'date',
    ];

    // Relaciones
    public function ordenPago(): BelongsTo
    {
        return $this->belongsTo(OrdenPago::class);
    }

    public function cuentaCobro(): BelongsTo
    {
        return $this->belongsTo(CuentaCobro::class);
    }

    public function procesador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'procesado_por');
    }

    // Métodos auxiliares
    public static function generarNumeroComprobante(): string
    {
        $year = date('Y');
        $month = date('m');
        $ultimoPago = self::whereYear('fecha_pago', $year)
            ->whereMonth('fecha_pago', $month)
            ->orderBy('id', 'desc')
            ->first();

        $numero = $ultimoPago ? intval(substr($ultimoPago->numero_comprobante, -4)) + 1 : 1;
        
        return sprintf('COMP-%s%s-%04d', $year, $month, $numero);
    }

    public static function registrarPago($ordenPagoId, $cuentaCobroId, $valorPagado, $metodoPago, $archivoComprobante, $procesadoPor, $observaciones = null): self
    {
        $pago = self::create([
            'orden_pago_id' => $ordenPagoId,
            'cuenta_cobro_id' => $cuentaCobroId,
            'numero_comprobante' => self::generarNumeroComprobante(),
            'valor_pagado' => $valorPagado,
            'metodo_pago' => $metodoPago,
            'archivo_comprobante' => $archivoComprobante,
            'observaciones' => $observaciones,
            'fecha_pago' => now(),
            'procesado_por' => $procesadoPor,
        ]);

        // Actualizar orden de pago
        $pago->ordenPago->marcarComoPagada();

        // Actualizar cuenta de cobro
        $pago->cuentaCobro->marcarComoPagada();

        // Registrar en historial
        HistorialEstado::create([
            'modelo_tipo' => self::class,
            'modelo_id' => $pago->id,
            'estado_anterior' => null,
            'estado_nuevo' => 'pagado',
            'observaciones' => 'Pago realizado: ' . $pago->numero_comprobante,
            'usuario_id' => $procesadoPor,
        ]);

        return $pago;
    }
}