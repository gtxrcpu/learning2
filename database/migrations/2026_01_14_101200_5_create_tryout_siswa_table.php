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
        Schema::create('tryout_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')->constrained('tugas')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai')->nullable();
            $table->integer('sisa_waktu')->nullable()->comment('dalam detik');
            $table->decimal('total_nilai', 5, 2)->nullable();
            $table->enum('status', ['sedang_mengerjakan', 'selesai', 'timeout', 'diskualifikasi'])->default('sedang_mengerjakan');
            $table->string('session_token', 64)->nullable();
            $table->dateTime('last_activity')->nullable();
            $table->json('state')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tryout_siswa');
    }
};
