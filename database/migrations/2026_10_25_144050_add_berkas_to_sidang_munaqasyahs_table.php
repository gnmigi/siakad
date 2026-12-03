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
        Schema::table('sidang_munaqasyahs', function (Blueprint $table) {
            $table->string('berkas_naskah')->nullable()->after('ruangan_nama');
            $table->string('berkas_persetujuan')->nullable()->after('berkas_naskah');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sidang_munaqasyahs', function (Blueprint $table) {
            $table->dropColumn(['berkas_naskah', 'berkas_persetujuan']);
        });
    }
};
