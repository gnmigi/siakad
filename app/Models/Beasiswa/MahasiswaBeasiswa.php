<?php

namespace App\Models\Beasiswa;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Mahasantri;
use App\Models\User;
use App\Traits\HasLogAktivitas;
use Carbon\Carbon;

class MahasiswaBeasiswa extends Model
{
    use SoftDeletes, HasLogAktivitas;

    protected $table = 'mahasiswa_beasiswas';
    protected $guarded = [];

    // Presets
    const PRESET_PRESTASI = 'prestasi';
    const PRESET_TAHFIDZ = 'tahfidz';
    const PRESET_KELUARGA_ASATIDZ = 'keluarga_asatidz';
    const PRESET_KURANG_MAMPU = 'kurang_mampu';
    const PRESET_YAYASAN = 'yayasan';
    const PRESET_LAINNYA = 'lainnya';

    protected $casts = [
        'nilai_potongan' => 'decimal:2',
        'berlaku_mulai_semester' => 'integer',
        'berlaku_sampai_semester' => 'integer',
        'berlaku_sampai_tanggal' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Preset labels for display
     */
    public static function getPresets(): array
    {
        return [
            self::PRESET_PRESTASI => 'Beasiswa Prestasi',
            self::PRESET_TAHFIDZ => 'Beasiswa Tahfidz Al-Qur\'an',
            self::PRESET_KELUARGA_ASATIDZ => 'Beasiswa Keluarga Asatidz & Karyawan',
            self::PRESET_KURANG_MAMPU => 'Beasiswa Kurang Mampu / Yatim Dhuafa',
            self::PRESET_YAYASAN => 'Beasiswa Yayasan / Mitra Donatur',
            self::PRESET_LAINNYA => 'Lainnya / Khusus',
        ];
    }

    public function getPresetLabelAttribute(): string
    {
        $presets = self::getPresets();
        return $presets[$this->kategori_preset] ?? 'Beasiswa';
    }

    /**
     * Relasi ke Mahasantri
     */
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasantri::class, 'mahasiswa_id');
    }

    /**
     * Relasi ke pembuat (User / Admin)
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Cek apakah beasiswa berlaku untuk semester tertentu
     */
    public function isApplicableForSemester($semester): bool
    {
        if (!$this->is_active) {
            return false;
        }

        // If semester is null or 0, fallback to student current semester or 1
        if (!$semester) {
            $semester = $this->mahasiswa->semester ?? 1;
        }

        $semester = (int) $semester;

        if ($this->berlaku_mulai_semester && $semester < $this->berlaku_mulai_semester) {
            return false;
        }

        if ($this->berlaku_sampai_semester && $semester > $this->berlaku_sampai_semester) {
            return false;
        }

        if ($this->berlaku_sampai_tanggal && Carbon::now()->greaterThan($this->berlaku_sampai_tanggal)) {
            return false;
        }

        return true;
    }

    /**
     * Cek apakah beasiswa berlaku untuk tipe tagihan
     */
    public function isApplicableForBillType($billType): bool
    {
        if ($this->cakupan_tagihan === 'all') {
            return true;
        }

        if ($this->cakupan_tagihan === 'spp' && in_array($billType, ['semester', 'spp', 'bulanan'])) {
            return true;
        }

        if ($this->cakupan_tagihan === 'registrasi' && in_array($billType, ['one_time', 'registrasi', 'biaya_pmb'])) {
            return true;
        }

        return false;
    }

    /**
     * Hitung nilai potongan dari nominal tagihan
     */
    public function calculateDiscount($originalAmount): array
    {
        $originalAmount = (float) $originalAmount;

        if ($this->jenis_potongan === 'percentage') {
            $percent = min(100, max(0, (float) $this->nilai_potongan));
            $discount = round(($originalAmount * $percent) / 100, 2);
        } else {
            // Nominal rupiah
            $discount = min($originalAmount, max(0, (float) $this->nilai_potongan));
            $percent = $originalAmount > 0 ? round(($discount / $originalAmount) * 100) : 100;
        }

        $finalAmount = max(0, $originalAmount - $discount);

        return [
            'original_amount' => $originalAmount,
            'discount_amount' => $discount,
            'final_amount' => $finalAmount,
            'discount_percentage' => (int) $percent,
            'is_full_scholarship' => ($finalAmount == 0 || $percent >= 100),
        ];
    }
}
