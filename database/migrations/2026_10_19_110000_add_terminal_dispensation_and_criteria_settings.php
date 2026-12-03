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
        // 1. Add dispensation columns to mahasiswas table
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->date('dispensation_until')->nullable()->after('terminated_by')->comment('Batas waktu keringanan/dispensasi terminal');
            $table->text('dispensation_reason')->nullable()->after('dispensation_until')->comment('Alasan atau perjanjian pelunasan dispensasi');
            $table->unsignedBigInteger('dispensation_by')->nullable()->after('dispensation_reason')->comment('User/Admin yang memberikan dispensasi');
            $table->timestamp('dispensation_at')->nullable()->after('dispensation_by')->comment('Waktu dispensasi diberikan');

            $table->foreign('dispensation_by')->references('id')->on('users')->onDelete('set null');
        });

        // 2. Add terminal criteria configuration to web_settings table
        Schema::table('web_settings', function (Blueprint $table) {
            $table->string('terminal_criteria_mode', 20)->default('either')->after('max_login_attempts')
                ->comment('Mode kriteria terminal: days, semesters, either (OR), both (AND)');
            $table->integer('terminal_days_overdue')->default(60)->after('terminal_criteria_mode')
                ->comment('Batas hari keterlambatan tagihan SPP');
            $table->integer('terminal_unpaid_semesters')->default(2)->after('terminal_days_overdue')
                ->comment('Batas jumlah semester menunggak SPP');
            $table->decimal('terminal_min_amount', 15, 2)->default(0)->after('terminal_unpaid_semesters')
                ->comment('Minimal total tunggakan untuk dikenakan terminal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->dropForeign(['dispensation_by']);
            $table->dropColumn([
                'dispensation_until',
                'dispensation_reason',
                'dispensation_by',
                'dispensation_at'
            ]);
        });

        Schema::table('web_settings', function (Blueprint $table) {
            $table->dropColumn([
                'terminal_criteria_mode',
                'terminal_days_overdue',
                'terminal_unpaid_semesters',
                'terminal_min_amount'
            ]);
        });
    }
};
