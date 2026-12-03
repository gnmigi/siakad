<?php

namespace App\Models\Akademik;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Dosen;

class PenilaianSidangMunaqasyah extends Model
{
    use HasFactory;

    protected $table = 'penilaian_sidang_munaqasyahs';

    protected $guarded = ['id'];

    protected $casts = [
        'nilai_metodologi' => 'decimal:2',
        'nilai_penguasaan_materi' => 'decimal:2',
        'nilai_penyajian_bahasa' => 'decimal:2',
        'nilai_adab_sikap' => 'decimal:2',
        'nilai_total' => 'decimal:2',
        'is_locked' => 'boolean',
        'submitted_at' => 'datetime',
    ];

    public function sidang()
    {
        return $this->belongsTo(SidangMunaqasyah::class, 'sidang_id');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    public function getPeranLabelAttribute(): string
    {
        return match ($this->peran) {
            'ketua' => 'Ketua Sidang',
            'sekretaris' => 'Sekretaris Sidang',
            'penguji_1' => 'Penguji I (Utama)',
            'penguji_2' => 'Penguji II',
            'pembimbing_1' => 'Pembimbing I',
            'pembimbing_2' => 'Pembimbing II',
            default => ucfirst(str_replace('_', ' ', $this->peran)),
        };
    }

    /**
     * Hitung nilai total secara otomatis berdasarkan bobot Ma'had Aly
     * Metodologi: 20%, Penguasaan Kitab/Materi: 40%, Bahasa Arab/Tulis: 25%, Adab & Sikap: 15%
     */
    public function hitungNilaiTotal(): float
    {
        $metodologi = (float) ($this->nilai_metodologi ?? 0) * 0.20;
        $materi = (float) ($this->nilai_penguasaan_materi ?? 0) * 0.40;
        $bahasa = (float) ($this->nilai_penyajian_bahasa ?? 0) * 0.25;
        $adab = (float) ($this->nilai_adab_sikap ?? 0) * 0.15;

        $total = round($metodologi + $materi + $bahasa + $adab, 2);
        $this->nilai_total = $total;
        return $total;
    }
}
