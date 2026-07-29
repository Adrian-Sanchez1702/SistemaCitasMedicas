<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicos', function (Blueprint $table) {
            $table->id('id_medico');
            $table->foreignId('id_usuario')
                ->unique()
                ->constrained('usuarios', 'id_usuario')
                ->cascadeOnDelete();
            $table->foreignId('id_especialidad')
                ->nullable()
                ->constrained('especialidades', 'id_especialidad')
                ->nullOnDelete();
            $table->string('cedula_profesional', 30)->nullable();
            $table->text('horario_atencion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicos');
    }
};
