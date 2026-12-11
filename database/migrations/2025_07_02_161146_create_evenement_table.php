<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('evenement', function (Blueprint $table) {
        $table->id();
        $table->string('type', 100);
        $table->string('theme', 200);
        $table->date('date_debut');
        $table->date('date_fin');
        $table->time('heure_debut');
        $table->time('heure_fin');
        $table->string('statut', 50)->default('Planifié');
        $table->foreignId('formateur_id')->nullable()->constrained('formateur')->nullOnDelete();
        $table->foreignId('salle_id')->nullable()->constrained('salles')->nullOnDelete();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('evenement');
    }
};
