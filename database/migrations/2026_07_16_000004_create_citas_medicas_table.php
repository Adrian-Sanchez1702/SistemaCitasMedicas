<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas_medicas', function (Blueprint $table) {
            $table->id('id_cita');
            $table->foreignId('id_paciente')
                ->constrained('pacientes', 'id_paciente')
                ->cascadeOnDelete();
            $table->foreignId('id_medico')
                ->constrained('medicos', 'id_medico')
                ->cascadeOnDelete();
            $table->date('fecha_cita');
            $table->time('hora_cita');
            $table->string('motivo_consulta', 500)->nullable();
            $table->string('estado_cita', 30)->default('pendiente');
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->unique(['id_medico', 'fecha_cita', 'hora_cita']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas_medicas');
    }
};
