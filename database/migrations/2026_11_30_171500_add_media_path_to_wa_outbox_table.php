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
        Schema::table('wa_outbox', function (Blueprint $table) {
            if (!Schema::hasColumn('wa_outbox', 'media_path')) {
                $table->string('media_path')->nullable()->after('text');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wa_outbox', function (Blueprint $table) {
            if (Schema::hasColumn('wa_outbox', 'media_path')) {
                $table->dropColumn('media_path');
            }
        });
    }
};
