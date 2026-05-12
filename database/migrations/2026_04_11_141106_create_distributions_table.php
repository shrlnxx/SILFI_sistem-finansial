<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('distributions', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('mode'); // auto, manual 
            $table->foreignId('source_bidang_id')->nullable()->constrained('bidangs')->nullOnDelete();
            $table->foreignId('bidang_id')->constrained('bidangs')->cascadeOnDelete();
            $table->decimal('nominal', 15, 2);
            $table->text('keterangan')->nullable();
            $table->string('ref_type')->nullable(); // e.g. 'Payment'
            $table->unsignedBigInteger('ref_id')->nullable();
            $table->foreignId('tahun_ajaran_id')->nullable()->constrained('tahun_ajarans')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            

        });
    }

    public function down(): void {
        Schema::dropIfExists('distributions');
    }
};
