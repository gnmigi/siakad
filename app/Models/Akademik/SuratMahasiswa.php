<?php

namespace App\Models\Akademik;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Mahasantri;
use App\Models\Akademik\TahunAkademik;
use Illuminate\Support\Str;

class SuratMahasiswa extends Model
{
    use HasFactory;

    protected $table = 'surat_mahasiswas';

    protected $fillable = [
        'mahasiswa_id',
        'jenis_surat',
        'nomor_surat',
        'keperluan',
        'tahun_akademik_id',
        'semester',
        'token',
        'download_count',
        'pejabat_nama',
        'pejabat_jabatan',
        'pejabat_nip',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'semester' => 'integer',
        'download_count' => 'integer',
    ];

    /**
     * Auto-generate secure token on create
     */
    protected static function booted()
    {
        static::creating(function ($surat) {
            if (empty($surat->token)) {
                $surat->token = Str::random(32);
            }
        });
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasantri::class, 'mahasiswa_id');
    }

    public function tahunAkademik()
    {
        return $this->belongsTo(TahunAkademik::class, 'tahun_akademik_id');
    }

    /**
     * URL Verifikasi Publik
     */
    public function getVerificationUrlAttribute(): string
    {
        return route('verifikasi-surat.show', $this->token);
    }

    /**
     * Label jenis surat
     */
    public function getJenisSuratLabelAttribute(): string
    {
        $labels = [
            'aktif_kuliah' => 'Surat Keterangan Aktif Kuliah',
            'izin_penelitian' => 'Surat Izin Penelitian / Observasi',
            'bebas_sanksi' => 'Surat Keterangan Berkelakuan Baik',
        ];

        return $labels[$this->jenis_surat] ?? ucfirst(str_replace('_', ' ', $this->jenis_surat));
    }
}
