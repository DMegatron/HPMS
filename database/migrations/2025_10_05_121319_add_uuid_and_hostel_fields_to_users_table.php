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
        Schema::table('users', function (Blueprint $table) {
            // Add UUID column
            $table->uuid('uuid')->unique()->after('id');
            
            // Add role column if it doesn't exist
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'user'])->default('user')->after('password');
            }
            
            // Add hostel and student information fields
            $table->string('hostel_room_no')->nullable()->after('role');
            $table->string('guardian_name')->nullable()->after('hostel_room_no');
            $table->string('guardian_contact_no')->nullable()->after('guardian_name');
            $table->enum('guardian_relation', ['father', 'mother', 'guardian', 'other'])->nullable()->after('guardian_contact_no');
            
            // Add student specific fields
            $table->string('student_id')->nullable()->unique()->after('guardian_relation');
            $table->string('course')->nullable()->after('student_id');
            $table->string('year')->nullable()->after('course');
            $table->string('department')->nullable()->after('year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'uuid',
                'hostel_room_no',
                'guardian_name', 
                'guardian_contact_no',
                'guardian_relation',
                'student_id',
                'course',
                'year',
                'department'
            ]);
        });
    }
};
