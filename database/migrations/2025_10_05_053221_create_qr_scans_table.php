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
        Schema::create('qr_scans', function (Blueprint $table) {
            $table->id();
            $table->morphs('scannable'); // gate_passes or leave_passes
            $table->enum('scan_type', ['exit', 'entry']); // Type of scan
            $table->datetime('scanned_at'); // When the scan happened
            $table->string('scanned_by')->nullable(); // Security person name/ID
            $table->string('scanner_device')->nullable(); // Device used for scanning
            $table->text('notes')->nullable(); // Any additional notes
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qr_scans');
    }
};
