<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE gethelp
            MODIFY status ENUM(
                'open',
                'in_progress',
                'resolved',
                'closed',
                'cancelled'
            ) NOT NULL DEFAULT 'open'
        ");
    }

    public function down(): void
    {
        // Convert cancelled records before removing the enum value.
        DB::table('gethelp')
            ->where('status', 'cancelled')
            ->update(['status' => 'closed']);

        DB::statement("
            ALTER TABLE gethelp
            MODIFY status ENUM(
                'open',
                'in_progress',
                'resolved',
                'closed'
            ) NOT NULL DEFAULT 'open'
        ");
    }
};