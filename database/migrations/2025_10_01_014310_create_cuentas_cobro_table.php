<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cuentas_cobro', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contrato_id')->constrained('contratos')->onDelete('cascade');
            $table->foreignId('actividad_id')->constrained('actividades')->onDelete('cascade');
            $table->foreignId('contratista_id')->constrained('users')->onDelete('cascade');
            $table->string('numero_cuenta', 50)->unique(); // Ej: CC-2024-001
            $table->string('nombre', 200);
            $table->text('descripcion')->nullable();
            $table->decimal('valor', 15, 2);
            $table->string('archivo_evidencia', 255)->nullable(); // Ruta FTP
            $table->string('archivo_informe_cumplimiento', 255)->nullable(); // Informe de cumplimiento de metas
            $table->enum('estado', [
                'pendiente_supervisor',
                'aprobada_supervisor',
                'rechazada_supervisor',
                'pendiente_tesoreria',
                'pendiente_alcalde',
                'aprobada_alcalde',
                'pagada',
                'cuenta_por_pagar'
            ])->default('pendiente_supervisor');
            $table->text('motivo_rechazo')->nullable();
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('fecha_aprobacion_supervisor')->nullable();
            $table->timestamp('fecha_rechazo_supervisor')->nullable();
            $table->timestamp('fecha_aprobacion_alcalde')->nullable();
            $table->timestamp('fecha_pago')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->index('contrato_id');
            $table->index('contratista_id');
            $table->index('estado');
            $table->index('numero_cuenta');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cuentas_cobro');
    }
};