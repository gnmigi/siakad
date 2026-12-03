<?php

namespace App\Models\Akademik;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Dosen;

class BimbinganTugasAkhir extends Model
{
    use HasFactory;

    protected $table = 'bimbingan_tugas_akhirs';

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_bimbingan' => 'date',
    ];

    public function tugasAkhir()
    {
        return $this->belongsTo(TugasAkhir::class, 'tugas_akhir_id');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    public function getTahapLabelAttribute(): string
    {
        return match ($this->tahap) {
            'proposal' => 'Draft Proposal',
            'bab_1_3' => 'Bab I - III (Pendahuluan s.d. Metodologi)',
            'bab_4_5' => 'Bab IV - V (Pembahasan & Penutup)',
            'naskah_lengkap' => 'Naskah Lengkap Risalah',
            'revisi_sidang' => 'Revisi Pasca Sidang',
            default => ucfirst(str_replace('_', ' ', $this->tahap)),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'Menunggu Respon Dosen',
            'revisi' => 'Perlu Perbaikan / Revisi',
            'disetujui' => 'ACC / Disetujui',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => '<span class="badge bg-warning-lt px-2 py-1"><i class="fas fa-clock me-1"></i>Menunggu Respon</span>',
            'revisi' => '<span class="badge bg-danger-lt px-2 py-1"><i class="fas fa-pencil-alt me-1"></i>Perlu Revisi</span>',
            'disetujui' => '<span class="badge bg-success-lt px-2 py-1"><i class="fas fa-check-circle me-1"></i>ACC / Disetujui</span>',
            default => '<span class="badge bg-secondary">' . e($this->status) . '</span>',
        };
    }
}
