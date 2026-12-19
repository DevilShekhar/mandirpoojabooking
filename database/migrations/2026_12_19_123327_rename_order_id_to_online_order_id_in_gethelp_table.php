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
            $table->renameColumn('order_id', 'online_order_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gethelp', function (Blueprint $table) {
            $table->renameColumn('online_order_id', 'order_id');
        });
    }
};