<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('support_ticket_replies', function (Blueprint $table) {

            // Existing support_ticket_id must become nullable.
            $table->unsignedBigInteger('support_ticket_id')
                ->nullable()
                ->change();

            // New relationship for Get Help tickets.
            $table->unsignedBigInteger('get_help_id')
                ->nullable()
                ->after('support_ticket_id');

            $table->foreign('get_help_id')
                ->references('id')
                ->on('gethelp')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('support_ticket_replies', function (Blueprint $table) {

            $table->dropForeign(['get_help_id']);
            $table->dropColumn('get_help_id');

            $table->unsignedBigInteger('support_ticket_id')
                ->nullable(false)
                ->change();
        });
    }
};