<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auditoria_actividades', function (Blueprint $table) {
            $table->id('id_auditoria');
            $table->foreignId('id_usuario')
                ->nullable()
                ->constrained('usuarios', 'id_usuario')
                ->nullOnDelete();
            $table->string('accion', 100);
            $table->string('tabla_afectada', 100)->nullable();
            $table->text('descripcion')->nullable();
            $table->string('ip_usuario', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditoria_actividades');
    }
};
