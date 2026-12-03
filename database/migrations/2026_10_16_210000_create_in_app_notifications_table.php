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
        if (!Schema::hasTable('in_app_notifications')) {
            Schema::create('in_app_notifications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('user_type')->nullable()->index();
                $table->string('target_role', 50)->default('admin')->index(); // 'admin', 'dosen', 'mahasiswa', 'all'
                $table->string('type', 100)->default('system')->index();
                $table->string('title');
                $table->text('message');
                $table->string('url')->nullable();
                $table->string('icon', 100)->nullable();
                $table->string('color', 50)->nullable()->default('red'); // 'red', 'green', 'blue', 'warning'
                $table->json('data')->nullable();
                $table->timestamp('read_at')->nullable()->index();
                $table->json('read_by')->nullable();
                $table->timestamp('cleared_at')->nullable()->index();
                $table->json('cleared_by')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('in_app_notifications');
    }
};
