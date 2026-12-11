<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historiques', function (Blueprint $table) {
            $table->id();
            $table->string('description');
            $table->string('icon')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Lien avec utilisateur
            $table->string('action_type')->nullable(); // Ex: 'creation', 'modification'
            $table->morphs('historizable'); // Pour lier à différents modèles
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historiques');
    }
};
