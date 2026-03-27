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
        Schema::table('tugas', function (Blueprint $table) {
            $table->boolean('is_free')->default(false)->after('status')->comment('Apakah course gratis');
            $table->decimal('price', 10, 2)->nullable()->after('is_free')->comment('Harga course dalam rupiah');
            $table->integer('bank_soal_count')->nullable()->after('price')->comment('Jumlah soal dalam bank soal course');
            $table->decimal('rating', 3, 2)->default(0.00)->after('bank_soal_count')->comment('Rating course (0.00 - 5.00)');
            $table->unsignedInteger('enrollment_count')->default(0)->after('rating')->comment('Jumlah siswa yang mendaftar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            $table->dropColumn(['is_free', 'price', 'bank_soal_count', 'rating', 'enrollment_count']);
        });
    }
};
