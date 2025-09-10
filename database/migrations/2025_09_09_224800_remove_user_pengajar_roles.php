<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, update any existing users with 'user' or 'pengajar' roles to 'siswa'
        DB::table('users')
            ->whereIn('role', ['user', 'pengajar'])
            ->update(['role' => 'siswa']);

        // Then modify the enum to remove 'user' and 'pengajar'
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'siswa', 'alumni') NOT NULL DEFAULT 'siswa'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add back the removed roles
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'siswa', 'alumni', 'user', 'pengajar') NOT NULL DEFAULT 'siswa'");
    }
};
