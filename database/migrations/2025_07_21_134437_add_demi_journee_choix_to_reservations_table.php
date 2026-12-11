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
        $table->string('demi_journee_choix')->nullable()->after('duree_type');
    });
}

public function down()
{
    Schema::table('reservation', function (Blueprint $table) {
        $table->dropColumn('demi_journee_choix');
    });
}

};
