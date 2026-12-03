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
        Schema::table('payment_verifications', function (Blueprint $table) {
            if (!Schema::hasColumn('payment_verifications', 'proof_hash')) {
                $table->string('proof_hash', 64)->nullable()->after('proof_file')->index();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_verifications', function (Blueprint $table) {
            if (Schema::hasColumn('payment_verifications', 'proof_hash')) {
                $table->dropColumn('proof_hash');
            }
        });
    }
};
