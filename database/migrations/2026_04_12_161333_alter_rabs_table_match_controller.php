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
        Schema::table('rabs', function (Blueprint $table) {
            if (Schema::hasColumn('rabs', 'amount') && !Schema::hasColumn('rabs', 'total_rab')) {
                $table->renameColumn('amount', 'total_rab');
            }
            
            if (!Schema::hasColumn('rabs', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('total_rab');
            }
            
            if (!Schema::hasColumn('rabs', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('keterangan')->constrained('users')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rabs', function (Blueprint $table) {
            if (Schema::hasColumn('rabs', 'total_rab')) {
                $table->renameColumn('total_rab', 'amount');
            }
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'keterangan']);
        });
    }
};
