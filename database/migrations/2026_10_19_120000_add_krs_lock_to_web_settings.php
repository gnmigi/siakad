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
        Schema::table('web_settings', function (Blueprint $table) {
            $table->boolean('krs_locked')->default(false)->after('terminal_min_amount');
            $table->text('krs_lock_message')->nullable()->after('krs_locked');
            $table->timestamp('krs_locked_at')->nullable()->after('krs_lock_message');
            $table->unsignedBigInteger('krs_locked_by')->nullable()->after('krs_locked_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('web_settings', function (Blueprint $table) {
            $table->dropColumn(['krs_locked', 'krs_lock_message', 'krs_locked_at', 'krs_locked_by']);
        });
    }
};
