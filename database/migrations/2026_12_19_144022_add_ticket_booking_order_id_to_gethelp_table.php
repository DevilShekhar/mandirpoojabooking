<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('gethelp', function (Blueprint $table) {
            $table->string('ticket_booking_order_id')
                ->nullable()
                ->after('sanatan_event_order_id');
        });
    }

    public function down(): void
    {
        Schema::table('gethelp', function (Blueprint $table) {
            $table->dropColumn('ticket_booking_order_id');
        });
    }
};
