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
        Schema::create('pengajuan_cutis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->onDelete('cascade');
            $table->foreignId('tahun_akademik_id')->nullable()->constrained('tahun_akademiks')->onDelete('set null');
            $table->unsignedTinyInteger('semester');
            $table->string('kategori_alasan'); // Kesehatan, Keuangan, Pekerjaan, Keluarga, Lainnya
            $table->text('alasan');
            $table->string('file_pendukung')->nullable();
            $table->enum('status', ['pending', 'disetujui', 'ditolak', 'dibatalkan'])->default('pending');
            $table->string('nomor_surat')->nullable();
            $table->string('token', 64)->nullable()->unique();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->dateTime('approved_at')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_cutis');
    }
};
