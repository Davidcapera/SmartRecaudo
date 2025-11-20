<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordenes_pago', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cuenta_cobro_id')->constrained('cuentas_cobro')->onDelete('cascade');
            $table->string('numero_orden', 50)->unique(); // Ej: OP-2024-001
            $table->decimal('valor', 15, 2);
            $table->text('concepto')->nullable();
            $table->enum('estado', [
                'pendiente_alcalde',
                'aprobada_alcalde',
                'rechazada_alcalde',
                'validando_fondos',
                'fondos_disponibles',
                'sin_fondos',
                'pagada'
            ])->default('pendiente_alcalde');
            $table->foreignId('creado_por')->constrained('users')->onDelete('cascade'); // Tesorería
            $table->foreignId('alcalde_id')->nullable()->constrained('users')->onDelete('set null');
            $table->boolean('tiene_fondos')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamp('fecha_aprobacion_alcalde')->nullable();
            $table->timestamp('fecha_validacion_fondos')->nullable();
            $table->timestamp('fecha_pago')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->index('cuenta_cobro_id');
            $table->index('estado');
            $table->index('numero_orden');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenes_pago');
    }
};