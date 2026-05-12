<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('journals', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('debit_coa_id')->nullable();
            $table->string('credit_coa_id')->nullable();
            $table->decimal('amount', 15, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->string('ref_type')->nullable(); // Payment, Expense, Income, Distribution
            $table->unsignedBigInteger('ref_id')->nullable();
            $table->foreignId('tahun_ajaran_id')->nullable()->constrained('tahun_ajarans')->nullOnDelete();
            $table->timestamps();
            
            $table->foreign('debit_coa_id')->references('id')->on('coas')->nullOnDelete();
            $table->foreign('credit_coa_id')->references('id')->on('coas')->nullOnDelete();
        });
    }

    public function down(): void {
        Schema::dropIfExists('journals');
    }
};
