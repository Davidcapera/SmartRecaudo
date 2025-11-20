<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contratos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contratista_id')->constrained('users')->onDelete('cascade');
            $table->string('nombre', 200);
            $table->decimal('valor', 15, 2);
            $table->text('descripcion')->nullable();
            $table->string('archivo_contrato', 255)->nullable(); // Ruta FTP
            $table->enum('estado', [
                'borrador',
                'pendiente_aprobacion',
                'aprobado',
                'rechazado',
                'en_ejecucion',
                'finalizado'
            ])->default('borrador');
            $table->text('motivo_rechazo')->nullable();
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('fecha_aprobacion')->nullable();
            $table->timestamp('fecha_rechazo')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Índices para optimizar consultas
            $table->index('estado');
            $table->index('contratista_id');
            $table->index('supervisor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contratos');
    }
};