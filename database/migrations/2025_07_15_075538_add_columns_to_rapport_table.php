<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToRapportTable extends Migration
{
    public function up()
    {
        Schema::table('reports', function (Blueprint $table) {
            // Ajoute les colonnes nécessaires
            $table->date('date_debut_periode')->nullable();
            $table->date('date_fin_periode')->nullable();
            $table->integer('nb_reservations')->default(0);
            $table->unsignedBigInteger('utilisateurs_id')->nullable();

            // Si utilisateurs_id est une clé étrangère vers utilisateurs.id, ajoute la contrainte (optionnel)
            $table->foreign('utilisateurs_id')->references('id')->on('utilisateurs')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('rapport', function (Blueprint $table) {
            // Supprimer les colonnes en cas de rollback
            $table->dropForeign(['utilisateurs_id']);
            $table->dropColumn([
                'type',
                'date_debut_periode',
                'date_fin_periode',
                'date_generation',
                'nb_reservations',
                'utilisateurs_id',
            ]);
        });
    }
}
