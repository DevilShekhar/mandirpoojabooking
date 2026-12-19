<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gethelp', function (Blueprint $table) {

            $table->id();

            // Support Ticket Number
            $table->string('ticket_number')->unique();

            // Online Puja Booking Reference
            $table->unsignedBigInteger('order_id');

            // Customer Information
            $table->unsignedBigInteger('customer_id')->nullable();

            // Help Request Details
            $table->string('help_category');
            $table->string('subject');
            $table->text('description');

            // Support Management
            $table->enum('status', [
                'open',
                'in_progress',
                'resolved',
                'closed'
            ])->default('open');

            $table->enum('priority', [
                'low',
                'medium',
                'high'
            ])->default('medium');

            // Assigned Support Executive
            $table->unsignedBigInteger('assigned_to')->nullable();

            // Admin Response
            $table->text('admin_remark')->nullable();
            $table->timestamp('resolved_at')->nullable();

            // Created and Updated By
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            // Timestamps
            $table->timestamps();

            // Booking Foreign Key
            $table->foreign('order_id')
                ->references('id')
                ->on('online_puja_orders')
                ->restrictOnDelete();

            // Indexes
            $table->index('customer_id');
            $table->index('status');
            $table->index('help_category');
            $table->index('assigned_to');
            $table->index('created_by');
            $table->index('updated_by');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gethelp');
    }
};