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
        Schema::table('gate_passes', function (Blueprint $table) {
            $table->boolean('is_expired')->default(false)->after('is_overdue');
        });

        Schema::table('leave_passes', function (Blueprint $table) {
            $table->boolean('is_expired')->default(false)->after('actual_exit_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gate_passes', function (Blueprint $table) {
            $table->dropColumn('is_expired');
        });

        Schema::table('leave_passes', function (Blueprint $table) {
            $table->dropColumn('is_expired');
        });
    }
};
