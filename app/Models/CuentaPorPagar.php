<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CuentaPorPagar extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cuentas_por_pagar';

    protected $fillable = [
        'orden_pago_id',
        'cuenta_cobro_id',
        'contratista_id',
        'numero_cuenta_pagar',
        'valor_pendiente',
        'estado',
        'fecha_estimada_pago',
        'motivo',
        'observaciones',
        'creado_por',
    ];

    protected $casts = [
        'valor_pendiente' => 'decimal:2',
        'fecha_estimada_pago' => 'date',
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

    public function contratista(): BelongsTo
    {
        return $this->belongsTo(User::class, 'contratista_id');
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    // Scopes
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeDelContratista($query, $contratistaId)
    {
        return $query->where('contratista_id', $contratistaId);
    }

    // Métodos auxiliares
    public static function generarNumeroCuentaPagar(): string
    {
        $year = date('Y');
        $ultimaCuenta = self::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $numero = $ultimaCuenta ? intval(substr($ultimaCuenta->numero_cuenta_pagar, -3)) + 1 : 1;
        
        return sprintf('CP-%s-%03d', $year, $numero);
    }

    public static function crear($ordenPagoId, $cuentaCobroId, $contratistaId, $valor, $motivo, $creadoPor, $fechaEstimada = null): self
    {
        $cuentaPorPagar = self::create([
            'orden_pago_id' => $ordenPagoId,
            'cuenta_cobro_id' => $cuentaCobroId,
            'contratista_id' => $contratistaId,
            'numero_cuenta_pagar' => self::generarNumeroCuentaPagar(),
            'valor_pendiente' => $valor,
            'estado' => 'pendiente',
            'motivo' => $motivo,
            'fecha_estimada_pago' => $fechaEstimada,
            'creado_por' => $creadoPor,
        ]);

        // Actualizar cuenta de cobro
        $cuentaCobro = CuentaCobro::find($cuentaCobroId);
        $cuentaCobro->marcarComoCuentaPorPagar();

        // Registrar en historial
        HistorialEstado::create([
            'modelo_tipo' => self::class,
            'modelo_id' => $cuentaPorPagar->id,
            'estado_anterior' => null,
            'estado_nuevo' => 'pendiente',
            'observaciones' => 'Cuenta por pagar creada: Sin fondos disponibles',
            'usuario_id' => $creadoPor,
        ]);

        return $cuentaPorPagar;
    }

    public function marcarComoPagadaTotal($usuarioId): bool
    {
        $this->update([
            'estado' => 'pagada_total',
            'valor_pendiente' => 0,
        ]);

        $this->registrarHistorial('pendiente', 'pagada_total', 'Cuenta por pagar pagada totalmente', $usuarioId);

        return true;
    }

    public function registrarPagoParcial($montoPagado, $usuarioId): bool
    {
        $nuevoValorPendiente = $this->valor_pendiente - $montoPagado;

        $this->update([
            'estado' => $nuevoValorPendiente > 0 ? 'pagada_parcial' : 'pagada_total',
            'valor_pendiente' => $nuevoValorPendiente,
        ]);

        $mensaje = "Pago parcial de $montoPagado. Saldo pendiente: $nuevoValorPendiente";
        $this->registrarHistorial($this->estado, $this->estado, $mensaje, $usuarioId);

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