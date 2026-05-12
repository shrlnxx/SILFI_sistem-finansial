<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('payment_types', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('group')->nullable(); // e.g. PSB, DAFTAR_ULANG, SYAHRIAH
            $table->decimal('nominal_default', 15, 2)->default(0);
            $table->boolean('butuh_bulan')->default(false);
            $table->boolean('bisa_cicil')->default(false);
            $table->string('kategori')->nullable(); // SYAHRIAH, DAFTAR_ULANG, PSB, UJIAN
            $table->string('rule_group')->nullable();
            $table->string('kas_coa_id')->nullable();
            $table->string('income_coa_id')->nullable();
            $table->timestamps();
            
            $table->foreign('kas_coa_id')->references('id')->on('coas')->nullOnDelete();
            $table->foreign('income_coa_id')->references('id')->on('coas')->nullOnDelete();
        });
    }

    public function down(): void {
        Schema::dropIfExists('payment_types');
    }
};
