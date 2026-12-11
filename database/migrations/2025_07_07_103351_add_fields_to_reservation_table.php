<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reservation', function (Blueprint $table) {
            $table->enum('motif', ['réunion', 'formation', 'workshop', 'autre'])->default('autre')->after('date_demande');
            $table->enum('duree_type', ['semi journée', 'journée complète', '2 jours', '3 jours', 'plus'])->after('motif');
            $table->integer('duree')->nullable()->after('duree_type');
            $table->text('equipements')->nullable()->after('duree');
            $table->boolean('pause_the')->default(false)->after('equipements');
            $table->boolean('pause_dejeuner')->default(false)->after('pause_the');
        });
    }

    public function down(): void
    {
        Schema::table('reservation', function (Blueprint $table) {
            $table->dropColumn([
                'nom', 'motif', 'duree_type', 'duree',
                'equipements', 'pause_the', 'pause_dejeuner'
            ]);
        });
    }
};
