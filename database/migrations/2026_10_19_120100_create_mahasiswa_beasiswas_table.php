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
        // 1. Create table mahasiswa_beasiswas
        Schema::create('mahasiswa_beasiswas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mahasiswa_id')->index();
            $table->string('kategori_preset')->default('prestasi'); // prestasi, tahfidz, keluarga_asatidz, kurang_mampu, yayasan, lainnya
            $table->string('nama_beasiswa_internal'); // Keterangan detail untuk Admin / Keuangan
            $table->string('label_publik')->default('Beasiswa'); // Label untuk Mahasantri (menjaga privasi)
            $table->string('jenis_potongan')->default('percentage'); // percentage, nominal
            $table->decimal('nilai_potongan', 8, 2)->default(100.00); // 100.00 untuk 100%, 50.00 untuk 50%
            $table->string('cakupan_tagihan')->default('all'); // all, spp, registrasi
            $table->integer('berlaku_mulai_semester')->default(1);
            $table->integer('berlaku_sampai_semester')->default(8);
            $table->date('berlaku_sampai_tanggal')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('catatan_internal')->nullable();
            
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('mahasiswa_id')->references('id')->on('mahasiswas')->onDelete('cascade');
        });

        // 2. Enhance tagihan_kuliahs with scholarship discount tracking fields
        Schema::table('tagihan_kuliahs', function (Blueprint $table) {
            $table->decimal('original_amount', 12, 2)->nullable()->after('amount');
            $table->decimal('potongan_beasiswa', 12, 2)->default(0)->after('original_amount');
            $table->integer('beasiswa_persen')->nullable()->after('potongan_beasiswa');
            $table->unsignedBigInteger('beasiswa_id')->nullable()->after('beasiswa_persen');
            $table->string('beasiswa_keterangan')->nullable()->after('beasiswa_id');
            $table->string('beasiswa_label_publik')->nullable()->default('Beasiswa')->after('beasiswa_keterangan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tagihan_kuliahs', function (Blueprint $table) {
            $table->dropColumn([
                'original_amount',
                'potongan_beasiswa',
                'beasiswa_persen',
                'beasiswa_id',
                'beasiswa_keterangan',
                'beasiswa_label_publik',
            ]);
        });

        Schema::dropIfExists('mahasiswa_beasiswas');
    }
};
