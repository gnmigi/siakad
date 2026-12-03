<?php

namespace App\Models\Akademik;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Mahasantri;
use App\Models\Dosen;
use App\Models\User;
use App\Models\Akademik\TahunAkademik;

class TugasAkhir extends Model
{
    use HasFactory;

    protected $table = 'tugas_akhirs';

    protected $guarded = ['id'];

    protected $casts = [
        'acc_dpa' => 'boolean',
        'acc_dpa_at' => 'datetime',
        'acc_fakultas' => 'boolean',
        'acc_fakultas_at' => 'datetime',
        'acc_kaprodi' => 'boolean',
        'acc_kaprodi_at' => 'datetime',
        'acc_sempro_pembimbing_1' => 'boolean',
        'acc_sempro_pembimbing_2' => 'boolean',
        'acc_munaqasyah_pembimbing_1' => 'boolean',
        'acc_munaqasyah_pembimbing_2' => 'boolean',
        'nilai_akhir_angka' => 'decimal:2',
        'tanggal_lulus' => 'date',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasantri::class, 'mahasiswa_id');
    }

    public function tahunAkademik()
    {
        return $this->belongsTo(TahunAkademik::class, 'tahun_akademik_id');
    }

    public function accFakultasUser()
    {
        return $this->belongsTo(User::class, 'acc_fakultas_by');
    }

    public function accKaprodiDosen()
    {
        return $this->belongsTo(Dosen::class, 'acc_kaprodi_by');
    }

    public function pembimbing1()
    {
        return $this->belongsTo(Dosen::class, 'pembimbing_1_id');
    }

    public function pembimbing2()
    {
        return $this->belongsTo(Dosen::class, 'pembimbing_2_id');
    }

    public function bimbingans()
    {
        return $this->hasMany(BimbinganTugasAkhir::class, 'tugas_akhir_id')->orderBy('tanggal_bimbingan', 'desc');
    }

    public function sidangs()
    {
        return $this->hasMany(SidangMunaqasyah::class, 'tugas_akhir_id')->orderBy('tanggal_sidang', 'desc');
    }

    public function sempro()
    {
        return $this->hasOne(SidangMunaqasyah::class, 'tugas_akhir_id')->where('jenis_sidang', 'sempro')->latestOfMany();
    }

    public function munaqasyah()
    {
        return $this->hasOne(SidangMunaqasyah::class, 'tugas_akhir_id')->where('jenis_sidang', 'munaqasyah')->latestOfMany();
    }

    /**
     * Cek apakah judul sudah sah disetujui untuk lanjut bimbingan:
     * Sah jika: (ACC DPA DAN ACC Fakultas) ATAU ACC Kaprodi
     */
    public function isFullyApproved(): bool
    {
        if ($this->acc_kaprodi) {
            return true;
        }

        return ($this->acc_dpa && $this->acc_fakultas);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'Draft Pengajuan',
            'diajukan' => 'Menunggu Verifikasi',
            'disetujui' => 'Judul Disetujui',
            'ditolak' => 'Judul Ditolak',
            'sempro' => 'Tahap Seminar Proposal',
            'bimbingan' => 'Tahap Bimbingan Naskah',
            'munaqasyah' => 'Tahap Sidang Munaqasyah',
            'revisi' => 'Revisi Pasca Sidang',
            'lulus' => 'Lulus Munaqasyah',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'draft' => '<span class="badge bg-secondary-lt px-2 py-1"><i class="fas fa-edit me-1"></i>Draft</span>',
            'diajukan' => '<span class="badge bg-warning-lt px-2 py-1"><i class="fas fa-clock me-1"></i>Menunggu Verifikasi</span>',
            'disetujui' => '<span class="badge bg-info-lt px-2 py-1"><i class="fas fa-check me-1"></i>Judul Disetujui</span>',
            'ditolak' => '<span class="badge bg-danger-lt px-2 py-1"><i class="fas fa-times me-1"></i>Ditolak</span>',
            'sempro' => '<span class="badge bg-primary-lt px-2 py-1"><i class="fas fa-chalkboard-teacher me-1"></i>Sempro</span>',
            'bimbingan' => '<span class="badge bg-purple-lt px-2 py-1"><i class="fas fa-book-reader me-1"></i>Bimbingan</span>',
            'munaqasyah' => '<span class="badge bg-azure-lt px-2 py-1"><i class="fas fa-graduation-cap me-1"></i>Munaqasyah</span>',
            'revisi' => '<span class="badge bg-orange-lt px-2 py-1"><i class="fas fa-sync me-1"></i>Revisi</span>',
            'lulus' => '<span class="badge bg-success-lt px-2 py-1"><i class="fas fa-award me-1"></i>Lulus</span>',
            default => '<span class="badge bg-secondary">' . e($this->status) . '</span>',
        };
    }

    public function getAccSemproCompleteAttribute(): bool
    {
        if ($this->pembimbing_2_id) {
            return $this->acc_sempro_pembimbing_1 && $this->acc_sempro_pembimbing_2;
        }
        return (bool) $this->acc_sempro_pembimbing_1;
    }

    public function getAccMunaqasyahCompleteAttribute(): bool
    {
        if ($this->pembimbing_2_id) {
            return $this->acc_munaqasyah_pembimbing_1 && $this->acc_munaqasyah_pembimbing_2;
        }
        return (bool) $this->acc_munaqasyah_pembimbing_1;
    }
}
