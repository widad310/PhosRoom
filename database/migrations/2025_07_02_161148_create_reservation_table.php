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
    Schema::create('reservation', function (Blueprint $table) {
        $table->id();
        $table->string('nom', 100);
        $table->date('date_demande')->default(DB::raw('CURDATE()'));
        $table->string('statut', 50)->default('En attente');
        $table->foreignId('utilisateur_id')->constrained('utilisateurs')->cascadeOnDelete();
        $table->foreignId('salle_id')->constrained('salles')->cascadeOnDelete();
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
        Schema::dropIfExists('reservation');
    }
};
