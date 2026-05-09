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
        Schema::table('admin_users', function (Blueprint $table) {
            if (!Schema::hasColumn('admin_users', 'id_club')) {
                $table->integer('id_club')->nullable()->after('password');
            } else {
                // Si la columna ya se creó en error en un intento anterior pero mal tipada
                $table->integer('id_club')->nullable()->change();
            }
            // Agregamos la constrain después de asegurarnos de su tipo
        });

        Schema::table('admin_users', function (Blueprint $table) {
            // Intentar dropear llave si existe para evitar error por si acaso no va, 
            // pero como falló en el fk, mejor tratamos de crearla:
            $table->foreign('id_club')->references('id_club')->on('clubes')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admin_users', function (Blueprint $table) {
            $table->dropForeign(['id_club']);
            $table->dropColumn('id_club');
        });
    }
};
