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
        Schema::table('nilai_mahasiswa', function (Blueprint $table) {
            $table->decimal('tugas', 5, 2)->nullable()->default(null)->change();
            $table->decimal('quiz', 5, 2)->nullable()->default(null)->change();
            $table->decimal('uts', 5, 2)->nullable()->default(null)->change();
            $table->decimal('uas', 5, 2)->nullable()->default(null)->change();
            $table->decimal('nilai_akhir', 5, 2)->nullable()->default(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nilai_mahasiswa', function (Blueprint $table) {
            $table->decimal('tugas', 5, 2)->nullable()->default(0)->change();
            $table->decimal('quiz', 5, 2)->nullable()->default(0)->change();
            $table->decimal('uts', 5, 2)->nullable()->default(0)->change();
            $table->decimal('uas', 5, 2)->nullable()->default(0)->change();
            $table->decimal('nilai_akhir', 5, 2)->nullable()->default(0)->change();
        });
    }
};
