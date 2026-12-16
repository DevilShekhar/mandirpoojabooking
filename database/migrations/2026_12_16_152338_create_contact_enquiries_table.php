<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_enquiries', function (Blueprint $table) {
            $table->id();

            // Customer Information
            $table->string('name');
            $table->string('email');
            $table->string('phone', 20);

            // Booking Information
            $table->string('booking_id')->nullable();

            // Enquiry Details
            $table->string('subject');
            $table->text('message');

            // Enquiry Status
            $table->enum('status', [
                'pending',
                'in_progress',
                'resolved',
                'closed'
            ])->default('pending');

            // Enquiry Submission Timestamp
            $table->timestamp('submitted_at')->useCurrent();

            // Laravel Timestamps
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_enquiries');
    }
};