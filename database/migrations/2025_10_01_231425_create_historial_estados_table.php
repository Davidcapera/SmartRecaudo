<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabla para llevar auditoría de cambios de estado en todo el sistema
        Schema::create('historial_estados', function (Blueprint $table) {
            $table->id();
            $table->string('modelo_tipo'); // Ej: App\Models\Contrato
            $table->unsignedBigInteger('modelo_id'); // ID del registro
            $table->string('estado_anterior', 100)->nullable();
            $table->string('estado_nuevo', 100);
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            // Índices
            $table->index(['modelo_tipo', 'modelo_id']);
            $table->index('usuario_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_estados');
    }
};
