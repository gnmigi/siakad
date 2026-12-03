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
        // 1. Tabel Utama: Risalah Ilmiah / Tugas Akhir / Skripsi
        Schema::create('tugas_akhirs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mahasiswa_id');
            $table->unsignedBigInteger('tahun_akademik_id')->nullable();
            $table->text('judul');
            $table->text('judul_arab')->nullable(); // Dukungan judul berbahasa Arab khas Ma'had Aly
            $table->text('abstrak')->nullable();
            $table->string('bidang_kajian', 100)->nullable(); // Misal: Fiqh, Ushul Fiqh, Hadits, Tarikh Islam
            $table->string('berkas_proposal')->nullable();
            $table->string('berkas_laporan_akhir')->nullable();

            // Status Progres Risalah Ilmiah
            // draft, diajukan, disetujui, ditolak, sempro, bimbingan, munaqasyah, revisi, lulus
            $table->string('status', 30)->default('diajukan');
            $table->text('catatan_verifikasi')->nullable();

            // === VERIFIKASI 3 TIER (DPA -> FAKULTAS -> KAPRODI) ===
            // 1. Verifikasi Dosen Penasehat Akademik (DPA)
            $table->boolean('acc_dpa')->default(false);
            $table->timestamp('acc_dpa_at')->nullable();
            $table->text('acc_dpa_catatan')->nullable();

            // 2. Verifikasi Bagian Akademik / Fakultas (Staf BAAK)
            $table->boolean('acc_fakultas')->default(false);
            $table->timestamp('acc_fakultas_at')->nullable();
            $table->unsignedBigInteger('acc_fakultas_by')->nullable();
            $table->text('acc_fakultas_catatan')->nullable();

            // 3. Verifikasi Kaprodi (Penyelarasan Takhasus / Pengesahan)
            $table->boolean('acc_kaprodi')->default(false);
            $table->timestamp('acc_kaprodi_at')->nullable();
            $table->unsignedBigInteger('acc_kaprodi_by')->nullable();
            $table->text('acc_kaprodi_catatan')->nullable();

            // Plotting Dosen Pembimbing Skripsi (Dospem 1 & Dospem 2)
            $table->unsignedBigInteger('pembimbing_1_id')->nullable();
            $table->unsignedBigInteger('pembimbing_2_id')->nullable();

            // Persetujuan Maju Sidang dari Pembimbing (ACC Munaqasyah)
            $table->boolean('acc_sempro_pembimbing_1')->default(false);
            $table->boolean('acc_sempro_pembimbing_2')->default(false);
            $table->boolean('acc_munaqasyah_pembimbing_1')->default(false);
            $table->boolean('acc_munaqasyah_pembimbing_2')->default(false);

            // Nilai Akhir & Kelulusan
            $table->decimal('nilai_akhir_angka', 5, 2)->nullable();
            $table->string('nilai_akhir_huruf', 5)->nullable();
            $table->date('tanggal_lulus')->nullable();

            $table->timestamps();

            // Relasi & Index
            $table->foreign('mahasiswa_id')->references('id')->on('mahasiswas')->onDelete('cascade');
            $table->foreign('tahun_akademik_id')->references('id')->on('tahun_akademiks')->nullOnDelete();
            $table->foreign('acc_fakultas_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('acc_kaprodi_by')->references('id')->on('dosens')->nullOnDelete();
            $table->foreign('pembimbing_1_id')->references('id')->on('dosens')->nullOnDelete();
            $table->foreign('pembimbing_2_id')->references('id')->on('dosens')->nullOnDelete();

            $table->index(['mahasiswa_id', 'status']);
            $table->index('pembimbing_1_id');
            $table->index('pembimbing_2_id');
        });

        // 2. Tabel Logbook Bimbingan Risalah Ilmiah (Khusus Dospem 1 & 2)
        Schema::create('bimbingan_tugas_akhirs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tugas_akhir_id');
            $table->unsignedBigInteger('dosen_id'); // Pembimbing 1 atau Pembimbing 2
            $table->date('tanggal_bimbingan');
            $table->string('tahap', 50)->default('proposal'); // proposal, bab_1_3, bab_4_5, naskah_lengkap, revisi_sidang
            $table->text('uraian_materi'); // Topik/bab yang dibahas
            $table->text('catatan_dosen')->nullable(); // Masukan/koreksi ustadz pembimbing
            $table->string('berkas_mahasiswa')->nullable(); // File PDF draft yang diajukan
            $table->string('berkas_koreksi_dosen')->nullable(); // File coretan/arahan dosen jika ada
            $table->string('status', 30)->default('menunggu'); // menunggu, revisi, disetujui

            $table->timestamps();

            $table->foreign('tugas_akhir_id')->references('id')->on('tugas_akhirs')->onDelete('cascade');
            $table->foreign('dosen_id')->references('id')->on('dosens')->onDelete('cascade');

            $table->index(['tugas_akhir_id', 'dosen_id']);
            $table->index('status');
        });

        // 3. Tabel Seminar Proposal & Sidang Munaqasyah
        Schema::create('sidang_munaqasyahs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tugas_akhir_id');
            $table->string('jenis_sidang', 30)->default('munaqasyah'); // sempro, munaqasyah
            $table->date('tanggal_sidang')->nullable();
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->unsignedBigInteger('ruang_id')->nullable();
            $table->string('ruangan_nama')->nullable(); // Cadangan jika ruang manual / aula / online

            // Dewan Penguji & Pimpinan Sidang
            $table->unsignedBigInteger('ketua_sidang_id')->nullable();
            $table->unsignedBigInteger('sekretaris_sidang_id')->nullable();
            $table->unsignedBigInteger('penguji_1_id')->nullable();
            $table->unsignedBigInteger('penguji_2_id')->nullable();

            // Administrasi & Verifikasi Berita Acara
            $table->string('berita_acara_nomor')->nullable();
            $table->string('berita_acara_token', 64)->unique()->nullable(); // Token QR Code verifikasi publik
            $table->string('status', 30)->default('diajukan'); // diajukan, dijadwalkan, berlangsung, lulus, lulus_revisi, mengulang, batal
            $table->text('catatan_sidang')->nullable();
            $table->date('batas_waktu_revisi')->nullable();
            $table->decimal('nilai_rata_rata', 5, 2)->nullable();

            $table->timestamps();

            $table->foreign('tugas_akhir_id')->references('id')->on('tugas_akhirs')->onDelete('cascade');
            $table->foreign('ruang_id')->references('id')->on('ruangs')->nullOnDelete();
            $table->foreign('ketua_sidang_id')->references('id')->on('dosens')->nullOnDelete();
            $table->foreign('sekretaris_sidang_id')->references('id')->on('dosens')->nullOnDelete();
            $table->foreign('penguji_1_id')->references('id')->on('dosens')->nullOnDelete();
            $table->foreign('penguji_2_id')->references('id')->on('dosens')->nullOnDelete();

            $table->index(['tugas_akhir_id', 'jenis_sidang']);
            $table->index('berita_acara_token');
        });

        // 4. Tabel Rubrik Penilaian Penguji Sidang Munaqasyah
        Schema::create('penilaian_sidang_munaqasyahs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sidang_id');
            $table->unsignedBigInteger('dosen_id');
            $table->string('peran', 30); // ketua, sekretaris, penguji_1, penguji_2, pembimbing_1, pembimbing_2

            // Rubrik Penilaian Komprehensif Ma'had Aly
            $table->decimal('nilai_metodologi', 5, 2)->nullable(); // Bobot metodologi penulisan ilmiah
            $table->decimal('nilai_penguasaan_materi', 5, 2)->nullable(); // Penguasaan maraji' / kitab kuning / substansi
            $table->decimal('nilai_penyajian_bahasa', 5, 2)->nullable(); // Kemampuan presentasi & kaidah bahasa
            $table->decimal('nilai_adab_sikap', 5, 2)->nullable(); // Adab, etika ilmiah, dan keteguhan santri
            $table->decimal('nilai_total', 5, 2)->nullable();

            $table->text('catatan_revisi')->nullable();
            $table->boolean('is_locked')->default(false);
            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();

            $table->foreign('sidang_id')->references('id')->on('sidang_munaqasyahs')->onDelete('cascade');
            $table->foreign('dosen_id')->references('id')->on('dosens')->onDelete('cascade');

            $table->unique(['sidang_id', 'dosen_id'], 'unique_penilaian_sidang_dosen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian_sidang_munaqasyahs');
        Schema::dropIfExists('sidang_munaqasyahs');
        Schema::dropIfExists('bimbingan_tugas_akhirs');
        Schema::dropIfExists('tugas_akhirs');
    }
};
