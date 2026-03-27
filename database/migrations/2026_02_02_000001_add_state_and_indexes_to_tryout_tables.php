<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('tryout_siswa', 'state')) {
            Schema::table('tryout_siswa', function (Blueprint $table) {
                $table->json('state')->nullable()->after('last_activity');
            });
        }

        Schema::table('tryout_siswa', function (Blueprint $table) {
            $table->index(['tugas_id', 'user_id', 'status'], 'tryout_siswa_tugas_user_status_index');
            $table->index(['user_id', 'status'], 'tryout_siswa_user_status_index');
            $table->index('last_activity', 'tryout_siswa_last_activity_index');
        });

        Schema::table('pengumpulan', function (Blueprint $table) {
            $table->index(['tryout_siswa_id', 'soal_id'], 'pengumpulan_tryout_soal_index');
            $table->index(['user_id', 'tugas_id'], 'pengumpulan_user_tugas_index');
        });
    }

    public function down(): void
    {
        Schema::table('pengumpulan', function (Blueprint $table) {
            $table->dropIndex('pengumpulan_tryout_soal_index');
            $table->dropIndex('pengumpulan_user_tugas_index');
        });

        Schema::table('tryout_siswa', function (Blueprint $table) {
            $table->dropIndex('tryout_siswa_tugas_user_status_index');
            $table->dropIndex('tryout_siswa_user_status_index');
            $table->dropIndex('tryout_siswa_last_activity_index');
        });

        if (Schema::hasColumn('tryout_siswa', 'state')) {
            Schema::table('tryout_siswa', function (Blueprint $table) {
                $table->dropColumn('state');
            });
        }
    }
};
