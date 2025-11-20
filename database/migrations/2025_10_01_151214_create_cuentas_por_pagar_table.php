<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cuentas_por_pagar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_pago_id')->constrained('ordenes_pago')->onDelete('cascade');
            $table->foreignId('cuenta_cobro_id')->constrained('cuentas_cobro')->onDelete('cascade');
            $table->foreignId('contratista_id')->constrained('users')->onDelete('cascade');
            $table->string('numero_cuenta_pagar', 50)->unique(); // Ej: CP-2024-001
            $table->decimal('valor_pendiente', 15, 2);
            $table->enum('estado', [
                'pendiente',
                'pagada_parcial',
                'pagada_total',
                'cancelada'
            ])->default('pendiente');
            $table->date('fecha_estimada_pago')->nullable();
            $table->text('motivo')->nullable(); // Por qué se creó la cuenta por pagar (sin fondos)
            $table->text('observaciones')->nullable();
            $table->foreignId('creado_por')->constrained('users')->onDelete('cascade'); // Tesorería
            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->index('orden_pago_id');
            $table->index('cuenta_cobro_id');
            $table->index('contratista_id');
            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cuentas_por_pagar');
    }
};