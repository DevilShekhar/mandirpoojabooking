<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gethelp_escalations', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('get_help_id');
            $table->string('ticket_number', 100)->index();

            $table->unsignedBigInteger('escalated_by');
            $table->unsignedBigInteger('assigned_admin_id')->nullable();

            $table->text('escalation_remark');

            $table->enum('status', [
                'pending',
                'in_progress',
                'returned',
                'resolved',
                'closed'
            ])->default('pending');

            $table->timestamp('escalated_at')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->timestamp('resolved_at')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();

            $table->foreign('get_help_id')
                ->references('id')
                ->on('gethelp')
                ->onDelete('cascade');

            $table->foreign('escalated_by')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->foreign('assigned_admin_id')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gethelp_escalations');
    }
};