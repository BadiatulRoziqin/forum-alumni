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
        // First, update any existing 'alumni' roles to 'siswa' temporarily
        DB::table('users')->where('role', 'alumni')->update(['role' => 'siswa']);
        
        // Drop the existing enum constraint
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'pengajar', 'siswa', 'alumni') DEFAULT 'siswa'");
        
        // Update back any users that should be alumni
        DB::table('users')->where('role', 'siswa')
            ->whereExists(function($query) {
                $query->select(DB::raw(1))
                      ->from('alumni_profiles')
                      ->whereRaw('alumni_profiles.user_id = users.id');
            })
            ->update(['role' => 'alumni']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Update alumni back to siswa
        DB::table('users')->where('role', 'alumni')->update(['role' => 'siswa']);
        
        // Revert to original enum
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'pengajar', 'siswa') DEFAULT 'siswa'");
    }
};
