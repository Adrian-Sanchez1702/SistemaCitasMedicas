<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {

            $table->id('id_usuario');

            $table->foreignId('id_rol')
                ->nullable()
                ->constrained('roles', 'id_rol')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->string('nombre',50);

            $table->string('apellido_paterno',50);

            $table->string('apellido_materno',50)->nullable();

            $table->string('email')->unique();

            $table->string('telefono',20)->nullable();

            $table->string('password');

            $table->boolean('estado')->default(true);

            $table->rememberToken();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
