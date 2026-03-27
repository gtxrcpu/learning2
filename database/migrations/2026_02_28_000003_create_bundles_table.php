<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Tabel bundle (paket kumpulan course)
        Schema::create('bundles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->string('cover_image')->nullable();
            $table->decimal('harga_normal', 10, 2)->default(0)->comment('Total harga satuan semua course');
            $table->decimal('harga_bundle', 10, 2)->default(0)->comment('Harga paket setelah diskon bundle');
            $table->unsignedTinyInteger('discount_percent')->default(0)->comment('Persentase diskon bundle 0-100');
            $table->boolean('status')->default(true)->comment('Aktif/non-aktif');
            $table->unsignedInteger('enrollment_count')->default(0);
            $table->dateTime('valid_start')->nullable();
            $table->dateTime('valid_end')->nullable();
            $table->timestamps();
        });

        // Pivot: bundle - course (tugas)
        Schema::create('bundle_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bundle_id')->constrained('bundles')->onDelete('cascade');
            $table->foreignId('tugas_id')->constrained('tugas')->onDelete('cascade');
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
            $table->unique(['bundle_id', 'tugas_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bundle_items');
        Schema::dropIfExists('bundles');
    }
};
