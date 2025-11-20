<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actividades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contrato_id')->constrained('contratos')->onDelete('cascade');
            $table->string('nombre', 200);
            $table->text('descripcion')->nullable();
            $table->date('fecha_limite')->nullable();
            $table->enum('estado', [
                'pendiente',
                'en_progreso',
                'completada_pendiente_validacion',
                'aprobada',
                'rechazada'
            ])->default('pendiente');
            $table->string('archivo_evidencia', 255)->nullable(); // Ruta FTP del documento cargado
            $table->text('observaciones_supervisor')->nullable();
            $table->foreignId('creado_por')->constrained('users')->onDelete('cascade'); // Supervisor que la creó
            $table->timestamp('fecha_completada')->nullable();
            $table->timestamp('fecha_aprobada')->nullable();
            $table->timestamp('fecha_rechazada')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->index('contrato_id');
            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividades');
    }
};