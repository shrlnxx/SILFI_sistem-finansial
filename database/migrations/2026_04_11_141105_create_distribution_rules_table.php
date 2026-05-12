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
        Schema::create('distribution_rules', function (Blueprint $table) {
            $table->id();
            $table->string('rule_group'); // jenis distribusi
            $table->foreignId('source_bidang_id')->constrained('bidangs')->cascadeOnDelete();
            $table->foreignId('target_bidang_id')->constrained('bidangs')->cascadeOnDelete();
            $table->string('mode'); // FIX / PERCENT
            $table->decimal('value', 15, 2);
            $table->integer('priority')->default(0);
            $table->timestamps();
            

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distribution_rules');
    }
};
