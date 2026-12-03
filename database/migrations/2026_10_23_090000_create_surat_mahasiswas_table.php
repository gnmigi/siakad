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
        Schema::create('surat_mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mahasiswa_id');
            $table->string('jenis_surat', 50)->default('aktif_kuliah');
            $table->string('nomor_surat', 100);
            $table->string('keperluan')->nullable();
            $table->unsignedBigInteger('tahun_akademik_id')->nullable();
            $table->integer('semester')->nullable();
            $table->string('token', 64)->unique();
            $table->integer('download_count')->default(1);
            $table->string('pejabat_nama')->nullable();
            $table->string('pejabat_jabatan')->nullable();
            $table->string('pejabat_nip')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['mahasiswa_id', 'jenis_surat']);
            $table->index('token');
            $table->foreign('mahasiswa_id')->references('id')->on('mahasiswas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_mahasiswas');
    }
};
