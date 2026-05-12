<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->cascadeOnDelete();
            $table->foreignId('payment_type_id')->constrained('payment_types')->cascadeOnDelete();
            $table->string('nama_item'); // e.g. "Syahriah Muharram 1446", "Ujian Semester 1"
            $table->decimal('nominal', 15, 2);
            $table->string('bulan_hijriyah')->nullable(); // e.g. "Muharram"
            $table->string('tahun_hijriyah')->nullable(); // e.g. "1446"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_items');
    }
};
