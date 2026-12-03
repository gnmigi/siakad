<?php

namespace App\Models\Akademik;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Dosen;
use App\Models\Infrastruktur\Ruang;

class SidangMunaqasyah extends Model
{
    use HasFactory;

    protected $table = 'sidang_munaqasyahs';

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_sidang' => 'date',
        'batas_waktu_revisi' => 'date',
        'nilai_rata_rata' => 'decimal:2',
    ];

    public function tugasAkhir()
    {
        return $this->belongsTo(TugasAkhir::class, 'tugas_akhir_id');
    }

    public function ruang()
    {
        return $this->belongsTo(Ruang::class, 'ruang_id');
    }

    public function ketuaSidang()
    {
        return $this->belongsTo(Dosen::class, 'ketua_sidang_id');
    }

    public function sekretarisSidang()
    {
        return $this->belongsTo(Dosen::class, 'sekretaris_sidang_id');
    }

    public function penguji1()
    {
        return $this->belongsTo(Dosen::class, 'penguji_1_id');
    }

    public function penguji2()
    {
        return $this->belongsTo(Dosen::class, 'penguji_2_id');
    }

    public function penilaians()
    {
        return $this->hasMany(PenilaianSidangMunaqasyah::class, 'sidang_id');
    }

    public function getJenisLabelAttribute(): string
    {
        return match ($this->jenis_sidang) {
            'sempro' => 'Seminar Proposal (Sempro)',
            'munaqasyah' => 'Sidang Munaqasyah Risalah',
            default => ucfirst($this->jenis_sidang),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'diajukan' => 'Menunggu Jadwal Sidang',
            'dijadwalkan' => 'Sidang Terjadwal',
            'berlangsung' => 'Sidang Berlangsung',
            'lulus' => 'Lulus Tanpa Revisi',
            'lulus_revisi' => 'Lulus dengan Revisi',
            'mengulang' => 'Tidak Lulus / Mengulang Sidang',
            'batal' => 'Dibatalkan',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'diajukan' => '<span class="badge bg-warning-lt px-2 py-1"><i class="fas fa-clock me-1"></i>Menunggu Jadwal</span>',
            'dijadwalkan' => '<span class="badge bg-info-lt px-2 py-1"><i class="fas fa-calendar-alt me-1"></i>Terjadwal</span>',
            'berlangsung' => '<span class="badge bg-primary-lt px-2 py-1"><i class="fas fa-spinner fa-spin me-1"></i>Berlangsung</span>',
            'lulus' => '<span class="badge bg-success-lt px-2 py-1"><i class="fas fa-check-double me-1"></i>Lulus</span>',
            'lulus_revisi' => '<span class="badge bg-teal-lt px-2 py-1"><i class="fas fa-check me-1"></i>Lulus Revisi</span>',
            'mengulang' => '<span class="badge bg-danger-lt px-2 py-1"><i class="fas fa-redo me-1"></i>Mengulang</span>',
            'batal' => '<span class="badge bg-secondary-lt px-2 py-1"><i class="fas fa-times me-1"></i>Batal</span>',
            default => '<span class="badge bg-secondary">' . e($this->status) . '</span>',
        };
    }

    public function getVerificationUrlAttribute(): string
    {
        return $this->berita_acara_token ? route('verifikasi-munaqasyah.show', $this->berita_acara_token) : '';
    }
}
