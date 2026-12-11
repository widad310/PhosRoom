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
    Schema::table('feedbacks', function ($table) {
        $table->unsignedTinyInteger('rating')->nullable()->after('message'); // Note de 1 à 5 étoiles, nullable si optionnel
    });
}

public function down()
{
    Schema::table('feedbacks', function ($table) {
        $table->dropColumn('rating');
    });
}

};
