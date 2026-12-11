<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('salles', function (Illuminate\Database\Schema\Blueprint $table) {
        $table->text('description')->nullable()->after('nom'); // ou après le champ que tu veux
    });
}

public function down()
{
    Schema::table('salles', function (Illuminate\Database\Schema\Blueprint $table) {
        $table->dropColumn('description');
    });
}

};
