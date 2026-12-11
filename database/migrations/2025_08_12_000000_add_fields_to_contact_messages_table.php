<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            if (!Schema::hasColumn('contact_messages', 'sender_id')) {
                $table->foreignId('sender_id')->after('id')->constrained('utilisateurs')->cascadeOnDelete();
            }
            if (!Schema::hasColumn('contact_messages', 'recipient_id')) {
                $table->foreignId('recipient_id')->after('sender_id')->constrained('utilisateurs')->cascadeOnDelete();
            }
            if (!Schema::hasColumn('contact_messages', 'message')) {
                $table->text('message')->after('recipient_id');
            }
            if (!Schema::hasColumn('contact_messages', 'read_at')) {
                $table->timestamp('read_at')->nullable()->after('message');
            }
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropForeign(['sender_id']);
            $table->dropForeign(['recipient_id']);
            $table->dropColumn(['sender_id', 'recipient_id', 'message', 'read_at']);
        });
    }
}; 