<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bidangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bidang');
            $table->string('type')->nullable(); // REVENUE, MIX, COST
            $table->string('in_coa_id')->nullable();
            $table->string('out_coa_id')->nullable();
            $table->string('dana_coa_id')->nullable();
            $table->text('keterangan')->nullable();
            $table->decimal('saldo', 15, 2)->default(0);
            $table->timestamps();
            
            $table->foreign('in_coa_id')->references('id')->on('coas')->nullOnDelete();
            $table->foreign('out_coa_id')->references('id')->on('coas')->nullOnDelete();
            $table->foreign('dana_coa_id')->references('id')->on('coas')->nullOnDelete();
        });
    }

    public function down(): void {
        Schema::dropIfExists('bidangs');
    }
};
