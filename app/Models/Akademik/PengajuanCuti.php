<?php

namespace App\Models\Akademik;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Mahasantri;
use App\Models\Akademik\TahunAkademik;
use App\Models\User;

class PengajuanCuti extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_cutis';

    protected $guarded = ['id'];

    protected $casts = [
        'approved_at' => 'datetime',
        'semester' => 'integer',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasantri::class, 'mahasiswa_id');
    }

    public function tahunAkademik()
    {
        return $this->belongsTo(TahunAkademik::class, 'tahun_akademik_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'pending' => 'Menunggu Verifikasi',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'pending' => '<span class="badge bg-warning-lt px-2 py-1"><i class="fas fa-clock me-1"></i>Menunggu Verifikasi</span>',
            'disetujui' => '<span class="badge bg-success-lt px-2 py-1"><i class="fas fa-check-circle me-1"></i>Disetujui</span>',
            'ditolak' => '<span class="badge bg-danger-lt px-2 py-1"><i class="fas fa-times-circle me-1"></i>Ditolak</span>',
            'dibatalkan' => '<span class="badge bg-secondary-lt px-2 py-1"><i class="fas fa-ban me-1"></i>Dibatalkan</span>',
            default => '<span class="badge bg-secondary">' . e($this->status) . '</span>',
        };
    }

    public function getVerificationUrlAttribute(): string
    {
        return $this->token ? route('verifikasi-surat.show', $this->token) : '';
    }
}
