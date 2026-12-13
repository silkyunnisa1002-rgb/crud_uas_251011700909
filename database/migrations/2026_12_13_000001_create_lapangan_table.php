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
        Schema::create('lapangan', function (Blueprint $table) {
            // Kolom wajib sesuai soal UAS
            $table->increments('id_lapangan');
            $table->string('gambar')->nullable();
            $table->string('nama_lapangan', 100);
            $table->string('jenis', 50);
            $table->string('lokasi');
            $table->string('kondisi', 30);

            // Kolom pendukung (opsional)
            $table->text('deskripsi')->nullable();
            $table->string('fasilitas')->nullable();
            $table->unsignedInteger('harga_sewa')->default(0);
            $table->string('jam_operasional', 50)->default('06.00 - 22.00');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lapangan');
    }
};
