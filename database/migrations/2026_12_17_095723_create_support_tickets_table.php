<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();

            // Unique ticket number
            $table->string('ticket_number')->unique();

            // Ticket priority
            $table->enum('priority', [
                'low',
                'medium',
                'high',
                'urgent'
            ])->default('medium');

            // Static service category
            $table->string('service_category')->default('other');

            // Booking or payment reference
            $table->enum('reference_type', [
                'booking',
                'payment_order'
            ])->nullable();

            $table->unsignedBigInteger('reference_id')->nullable();

            // Ticket details
            $table->string('subject');
            $table->longText('remark');

            // Assigned support executive
            $table->unsignedBigInteger('support_executive_id')->nullable();

            // Ticket status
            $table->enum('status', [
                'open',
                'in_progress',
                'resolved',
                'closed',
                'cancelled'
            ])->default('open');

            // Ticket creator
            $table->unsignedBigInteger('created_by');

            $table->timestamps();

            // Foreign keys
            $table->foreign('support_executive_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('created_by')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            // Indexes
            $table->index('status');
            $table->index('priority');
            $table->index('created_by');
            $table->index(['reference_type', 'reference_id']);
            $table->index(['support_executive_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_tickets');
    }
};