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
    Schema::table('salles', function (Blueprint $table) {
        $table->text('description')->nullable(); // nullable si tu veux permettre valeurs vides
    });
}

public function down()
{
    Schema::table('salles', function (Blueprint $table) {
        $table->dropColumn('description');
    });
}

};
