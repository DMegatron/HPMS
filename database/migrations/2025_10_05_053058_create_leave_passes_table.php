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
        Schema::create('leave_passes', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('purpose'); // Reason for leave
            $table->date('from_date'); // Start date
            $table->date('to_date'); // End date
            $table->text('destination'); // Where they're going
            $table->text('guardian_contact'); // Guardian contact info
            $table->enum('status', ['pending', 'approved', 'rejected', 'expired'])->default('pending');
            $table->boolean('coordinator_approved')->default(false); // Coordinator or HOD approval
            $table->boolean('warden_approved')->default(false);
            $table->boolean('guardian_approved')->default(false);
            $table->text('coordinator_remarks')->nullable();
            $table->text('warden_remarks')->nullable();
            $table->text('guardian_remarks')->nullable();
            $table->string('coordinator_name')->nullable(); // Name of approving coordinator/HOD
            $table->string('qr_code')->nullable(); // Generated after full approval
            $table->datetime('actual_exit_time')->nullable(); // Scanned by security
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_passes');
    }
};
