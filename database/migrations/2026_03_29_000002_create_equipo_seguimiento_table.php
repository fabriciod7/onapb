<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipo_seguimiento', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_equipo');
            $table->enum('tipo_usuario', ['jugador', 'aficionado']);
            $table->string('id_usuario'); // id_jugador (string) o id_aficionado (int as string)
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['id_equipo', 'tipo_usuario', 'id_usuario'], 'uq_seguimiento');
            $table->index(['tipo_usuario', 'id_usuario']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipo_seguimiento');
    }
};
