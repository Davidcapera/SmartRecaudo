<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'password',
        'activo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'activo' => 'boolean',
    ];

    // Relaciones como Contratista
    public function contratos(): HasMany
    {
        return $this->hasMany(Contrato::class, 'contratista_id');
    }

    public function cuentasCobro(): HasMany
    {
        return $this->hasMany(CuentaCobro::class, 'contratista_id');
    }

    public function cuentasPorPagar(): HasMany
    {
        return $this->hasMany(CuentaPorPagar::class, 'contratista_id');
    }

    // Relaciones como Supervisor
    public function contratosSupervisa(): HasMany
    {
        return $this->hasMany(Contrato::class, 'supervisor_id');
    }

    public function actividadesCreadas(): HasMany
    {
        return $this->hasMany(Actividad::class, 'creado_por');
    }

    public function cuentasCobroSupervisa(): HasMany
    {
        return $this->hasMany(CuentaCobro::class, 'supervisor_id');
    }

    // Relaciones como Tesorería
    public function ordenesPagoCreadas(): HasMany
    {
        return $this->hasMany(OrdenPago::class, 'creado_por');
    }

    public function pagosRealizados(): HasMany
    {
        return $this->hasMany(Pago::class, 'procesado_por');
    }

    // Relaciones como Alcalde
    public function ordenesPagoAprobadas(): HasMany
    {
        return $this->hasMany(OrdenPago::class, 'alcalde_id');
    }

    // Historial
    public function historialEstados(): HasMany
    {
        return $this->hasMany(HistorialEstado::class, 'usuario_id');
    }

    // Métodos auxiliares para roles
    public function esContratista(): bool
    {
        return $this->hasRole('contratista');
    }

    public function esSupervisor(): bool
    {
        return $this->hasRole('supervisor');
    }

    public function esTesoreria(): bool
    {
        return $this->hasRole('tesoreria');
    }

    public function esAlcalde(): bool
    {
        return $this->hasRole('alcalde');
    }
    public function esAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    // Métodos auxiliares
    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre} {$this->apellido}";
    }

    public function estaActivo(): bool
    {
        return $this->activo;
    }

    // Estadísticas para dashboard
    public function getEstadisticasContratista()
    {
        return [
            'contratos_activos' => $this->contratos()->whereIn('estado', ['aprobado', 'en_ejecucion'])->count(),
            'actividades_pendientes' => Actividad::whereHas('contrato', function($q) {
                $q->where('contratista_id', $this->id);
            })->where('estado', 'pendiente')->count(),
            'cuentas_cobro_pendientes' => $this->cuentasCobro()->where('estado', 'pendiente_supervisor')->count(),
            'cuentas_por_pagar' => $this->cuentasPorPagar()->where('estado', 'pendiente')->count(),
            'total_pagado' => Pago::whereHas('cuentaCobro', function($q) {
                $q->where('contratista_id', $this->id);
            })->sum('valor_pagado'),
        ];
    }

    public function getEstadisticasSupervisor()
    {
        return [
            'contratos_pendientes' => Contrato::where('estado', 'pendiente_aprobacion')->count(),
            'actividades_pendientes_validacion' => Actividad::whereHas('contrato', function($q) {
                $q->where('supervisor_id', $this->id);
            })->where('estado', 'completada_pendiente_validacion')->count(),
            'cuentas_cobro_pendientes' => CuentaCobro::where('estado', 'pendiente_supervisor')->count(),
            'contratos_supervisados' => $this->contratosSupervisa()->count(),
        ];
    }

    public function getEstadisticasTesoreria()
    {
        return [
            'ordenes_pendientes_crear' => CuentaCobro::where('estado', 'pendiente_tesoreria')->count(),
            'ordenes_aprobadas_alcalde' => OrdenPago::where('estado', 'aprobada_alcalde')->count(),
            'cuentas_por_pagar_activas' => CuentaPorPagar::where('estado', 'pendiente')->count(),
            'total_pagado_mes' => Pago::whereMonth('fecha_pago', now()->month)->sum('valor_pagado'),
        ];
    }

    public function getEstadisticasAlcalde()
    {
    return [
        'ordenes_pendientes' => OrdenPago::where('estado', 'pendiente_alcalde')->count(),
        'aprobadas_mes' => OrdenPago::where('alcalde_id', $this->id)
            ->whereMonth('fecha_aprobacion_alcalde', now()->month)
            ->whereYear('fecha_aprobacion_alcalde', now()->year)
            ->count(),
        'total_autorizado_mes' => OrdenPago::where('alcalde_id', $this->id)
            ->whereMonth('fecha_aprobacion_alcalde', now()->month)
            ->whereYear('fecha_aprobacion_alcalde', now()->year)
            ->sum('valor') ?? 0,
    ];
    }
}