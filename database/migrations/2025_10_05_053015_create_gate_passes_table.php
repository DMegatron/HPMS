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
        Schema::create('gate_passes', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('purpose'); // Reason for going out
            $table->datetime('from_datetime'); // Start time
            $table->datetime('to_datetime'); // End time
            $table->enum('pass_type', ['standard', 'special']); // standard (warden only) or special (guardian + warden)
            $table->enum('status', ['pending', 'approved', 'rejected', 'expired'])->default('pending');
            $table->text('guardian_contact')->nullable(); // Required for special passes
            $table->boolean('guardian_approved')->default(false); // For special passes
            $table->boolean('warden_approved')->default(false);
            $table->text('warden_remarks')->nullable();
            $table->text('guardian_remarks')->nullable();
            $table->string('qr_code')->nullable(); // Generated after approval
            $table->datetime('actual_exit_time')->nullable(); // Scanned by security
            $table->datetime('actual_entry_time')->nullable(); // Scanned by security
            $table->boolean('is_overdue')->default(false); // If student didn't return on time
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gate_passes');
    }
};
