<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('syahriah_categories', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // Abdi 1, Abdi 2, Mukim, Non Mukim, etc.
            $table->decimal('nominal', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('syahriah_categories');
    }
};
