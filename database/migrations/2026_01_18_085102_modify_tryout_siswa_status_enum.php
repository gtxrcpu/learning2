<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if we're using SQLite (for testing)
        if (DB::connection()->getDriverName() === 'sqlite') {
            // SQLite doesn't support ENUM, so we skip this migration in tests
            return;
        }

        // Modify the ENUM column to add 'diskualifikasi' value
        DB::statement("ALTER TABLE tryout_siswa MODIFY COLUMN status ENUM('sedang_mengerjakan', 'selesai', 'timeout', 'diskualifikasi') NOT NULL DEFAULT 'sedang_mengerjakan'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Check if we're using SQLite (for testing)
        if (DB::connection()->getDriverName() === 'sqlite') {
            // SQLite doesn't support ENUM, so we skip this migration in tests
            return;
        }

        // Rollback to original ENUM values
        DB::statement("ALTER TABLE tryout_siswa MODIFY COLUMN status ENUM('sedang_mengerjakan', 'selesai', 'timeout') NOT NULL DEFAULT 'sedang_mengerjakan'");
    }
};
