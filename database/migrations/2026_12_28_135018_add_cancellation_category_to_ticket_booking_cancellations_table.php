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
        Schema::table('ticket_booking_cancellations', function (Blueprint $table) {
            $table->string('cancellation_category')->nullable()
                ->after('cancellation_reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_booking_cancellations', function (Blueprint $table) {
            $table->dropColumn('cancellation_category');
        });
    }
};
