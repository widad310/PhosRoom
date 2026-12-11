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
    Schema::create('contact_messages', function (Blueprint $table) {
        $table->id();
        $table->foreignId('sender_id')->constrained('utilisateurs')->onDelete('cascade');
        $table->foreignId('recipient_id')->constrained('utilisateurs')->onDelete('cascade');
        $table->text('message');
        $table->timestamp('read_at')->nullable();
        $table->timestamps();
    });

    // Ajouter le champ read_at à la table notifications si elle existe
    if (Schema::hasTable('notifications')) {
        Schema::table('notifications', function (Blueprint $table) {
            if (!Schema::hasColumn('notifications', 'read_at')) {
                $table->timestamp('read_at')->nullable();
            }
        });
    }
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contact_messages');
        
        // Supprimer le champ read_at de la table notifications
        if (Schema::hasTable('notifications')) {
            Schema::table('notifications', function (Blueprint $table) {
                if (Schema::hasColumn('notifications', 'read_at')) {
                    $table->dropColumn('read_at');
                }
            });
        }
    }
};
