<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registros_clinicos', function (Blueprint $table) {
            $table->id('id_registro');
            $table->foreignId('id_historial')
                ->constrained('historiales_clinicos', 'id_historial')
                ->cascadeOnDelete();
            $table->foreignId('id_medico')
                ->constrained('medicos', 'id_medico')
                ->cascadeOnDelete();
            $table->foreignId('id_cita')
                ->nullable()
                ->constrained('citas_medicas', 'id_cita')
                ->nullOnDelete();
            $table->decimal('peso', 5, 2)->nullable();
            $table->decimal('estatura', 5, 2)->nullable();
            $table->decimal('temperatura', 4, 1)->nullable();
            $table->string('presion_arterial', 20)->nullable();
            $table->text('motivo_consulta')->nullable();
            $table->text('diagnostico')->nullable();
            $table->text('tratamiento')->nullable();
            $table->text('medicamentos')->nullable();
            $table->text('observaciones')->nullable();
            $table->text('notas_medicas')->nullable();
            $table->date('fecha');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registros_clinicos');
    }
};
