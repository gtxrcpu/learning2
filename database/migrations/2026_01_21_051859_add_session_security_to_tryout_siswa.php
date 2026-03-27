<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tryout_siswa', function (Blueprint $table) {
            // Check if columns don't already exist (they were added in the original migration)
            if (!Schema::hasColumn('tryout_siswa', 'session_token')) {
                $table->string('session_token')->nullable()->after('status');
            }
            if (!Schema::hasColumn('tryout_siswa', 'last_activity')) {
                $table->timestamp('last_activity')->nullable()->after('session_token');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tryout_siswa', function (Blueprint $table) {
            if (Schema::hasColumn('tryout_siswa', 'session_token')) {
                $table->dropColumn('session_token');
            }
            if (Schema::hasColumn('tryout_siswa', 'last_activity')) {
                $table->dropColumn('last_activity');
            }
        });
    }
};
