<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('support_ticket_replies', function (Blueprint $table) {
            $table->index(
                ['support_ticket_id', 'created_at'],
                'support_ticket_replies_ticket_date_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('support_ticket_replies', function (Blueprint $table) {
            $table->dropIndex(
                'support_ticket_replies_ticket_date_index'
            );
        });
    }
};