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
    Schema::create('evenement_participants', function (Blueprint $table) {
        $table->foreignId('evenement_id')->constrained('evenement')->cascadeOnDelete();
        $table->foreignId('participant_id')->constrained('participants')->cascadeOnDelete();
        $table->date('date_inscription')->default(DB::raw('CURDATE()'));
        $table->primary(['evenement_id', 'participant_id']);
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('evenement_participants');
    }
};
