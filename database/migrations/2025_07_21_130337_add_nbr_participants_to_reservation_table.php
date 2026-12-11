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
    Schema::table('reservation', function (Blueprint $table) {
        $table->integer('nbr_participants')->default(1); // ou nullable()
    });
}

public function down()
{
    Schema::table('reservation', function (Blueprint $table) {
        $table->dropColumn('nbr_participants');
    });
}

};
