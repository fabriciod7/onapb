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
        Schema::create('push_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('id_usuario'); // ID del jugador o aficionado
            $table->string('tipo_usuario'); // 'jugador' o 'aficionado'
            $table->text('endpoint'); // URL de suscripción del navegador
            $table->string('p256dh'); // Clave pública del navegador
            $table->string('auth'); // Token de autenticación del navegador
            $table->timestamps();

            $table->index(['id_usuario', 'tipo_usuario']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('push_subscriptions');
    }
};
