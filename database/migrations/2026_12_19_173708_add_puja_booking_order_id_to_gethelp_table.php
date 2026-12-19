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
            $table->unsignedBigInteger('puja_booking_order_id')
                ->nullable()
                ->after('ticket_booking_order_id');

            $table->index('puja_booking_order_id');
        });
    }

    public function down(): void
    {
        Schema::table('gethelp', function (Blueprint $table) {
            $table->dropIndex(['puja_booking_order_id']);
            $table->dropColumn('puja_booking_order_id');
        });
    }
};
