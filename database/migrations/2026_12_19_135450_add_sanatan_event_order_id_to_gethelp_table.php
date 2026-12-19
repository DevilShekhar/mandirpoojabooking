<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gethelp', function (Blueprint $table) {
            $table->unsignedBigInteger('sanatan_event_order_id')
                ->nullable()
                ->after('online_order_id')
                ->index();
        });
    }

    public function down(): void
    {
        Schema::table('gethelp', function (Blueprint $table) {
            $table->dropIndex(['sanatan_event_order_id']);
            $table->dropColumn('sanatan_event_order_id');
        });
    }
};