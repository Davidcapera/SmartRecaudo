<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_pago_id')->constrained('ordenes_pago')->onDelete('cascade');
            $table->foreignId('cuenta_cobro_id')->constrained('cuentas_cobro')->onDelete('cascade');
            $table->string('numero_comprobante', 100)->unique();
            $table->decimal('valor_pagado', 15, 2);
            $table->string('metodo_pago', 100)->nullable(); // Transferencia, cheque, etc.
            $table->string('archivo_comprobante', 255)->nullable(); // Ruta FTP del comprobante
            $table->text('observaciones')->nullable();
            $table->date('fecha_pago');
            $table->foreignId('procesado_por')->constrained('users')->onDelete('cascade'); // Usuario de tesorería
            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->index('orden_pago_id');
            $table->index('cuenta_cobro_id');
            $table->index('numero_comprobante');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};