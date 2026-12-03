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
        Schema::table('pertemuan_kuliahs', function (Blueprint $table) {
            if (!Schema::hasColumn('pertemuan_kuliahs', 'is_dosen_pengganti')) {
                $table->boolean('is_dosen_pengganti')->default(false)->after('asdos_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pertemuan_kuliahs', function (Blueprint $table) {
            if (Schema::hasColumn('pertemuan_kuliahs', 'is_dosen_pengganti')) {
                $table->dropColumn('is_dosen_pengganti');
            }
        });
    }
};
