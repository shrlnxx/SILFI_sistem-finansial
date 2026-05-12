<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('santris', function (Blueprint $table) {
            $table->id();
            $table->string('nis')->unique();
            $table->string('nama');
            $table->string('tipe_santri')->nullable(); // Mukim, Non Mukim
            $table->string('kategori_piutang')->nullable(); // Abdi 1, Abdi 2, Mukim, Non Mukim, etc.
            $table->string('angkatan')->nullable(); // Tahun ajaran masuk (e.g. "1447/1448 H")
            $table->date('tanggal_masuk')->nullable(); // Tanggal masuk masehi
            $table->string('bulan_hijri_masuk')->nullable(); // Muharram, Safar, etc.
            $table->string('tahun_hijri_masuk')->nullable(); // 1445, 1446, etc.
            $table->string('kamar')->nullable();
            $table->enum('status', ['aktif', 'alumni', 'keluar'])->default('aktif');
            $table->string('telepon')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('santris');
    }
};
