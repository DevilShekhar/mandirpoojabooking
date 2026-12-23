<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gethelp_escalation_replies', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('escalation_id');
            $table->unsignedBigInteger('user_id');

            $table->text('remark');

            $table->string('attachment')->nullable();
            $table->string('attachment_name')->nullable();

            $table->enum('message_type', [
                'internal',
                'customer'
            ])->default('internal');

            $table->enum('status', [
                'pending',
                'in_progress',
                'returned',
                'resolved',
                'closed'
            ])->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();

            $table->foreign('escalation_id')
                ->references('id')
                ->on('gethelp_escalations')
                ->onDelete('cascade');

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gethelp_escalation_replies');
    }
};