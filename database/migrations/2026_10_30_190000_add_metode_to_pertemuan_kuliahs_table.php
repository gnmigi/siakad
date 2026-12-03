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
        if (Schema::hasTable('pertemuan_kuliahs') && !Schema::hasColumn('pertemuan_kuliahs', 'metode')) {
            Schema::table('pertemuan_kuliahs', function (Blueprint $table) {
                $table->string('metode', 20)->default('Offline')->after('status'); // 'Offline' (Tatap Muka) atau 'Online' (Daring)
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('pertemuan_kuliahs') && Schema::hasColumn('pertemuan_kuliahs', 'metode')) {
            Schema::table('pertemuan_kuliahs', function (Blueprint $table) {
                $table->dropColumn('metode');
            });
        }
    }
};
