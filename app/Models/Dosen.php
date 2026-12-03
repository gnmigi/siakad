<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use App\Traits\HasLogAktivitas;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Akademik\JadwalKuliah;
use App\Models\Akademik\MataKuliah;
use App\Models\Mahasantri;
use App\Models\NilaiMahasiswa;

class Dosen extends Authenticatable
{
    use HasApiTokens, HasFactory, SoftDeletes ,HasLogAktivitas;

    protected $guarded=[];

    public function getTypeAttribute($value)
    {
        $types = [
            0 => 'Dosen Non-Aktif',                    // => Prefix dosen-nonaktif  => For Dosen Non-Aktif
            1 => 'Dosen Aktif',                        // => Prefix dosen           => For Dosen Aktif
            2 => 'Asisten Dosen',                      // => Prefix asdos           => For Asisten Dosen
        ];

        return isset($types[$value]) ? $types[$value] : 'Unknown';
    }

    public function getPhotoAttribute($value)
    {
        if (empty($value) || $value === 'default.jpg' || $value === 'placeholder.jpg') {
            return asset('storage/images/profile/default.jpg');
        }
        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }
        return is_file(storage_path('app/public/images/profile/' . $value))
            ? asset('storage/images/profile/' . $value)
            : asset('storage/images/profile/default.jpg');
    }


    public function getRawTypeAttribute()
    {
        return $this->attributes['type'];
    }

    public function getWaPhoneAttribute()
    {
        if ($this->phone) {
            return preg_replace('/^0/', '62', $this->phone);
        }

        return null;
    }

    public function getPrefixAttribute()
    {
        $prefixes = [
            0 => 'dosen-nonaktif.',
            1 => 'dosen.',
            2 => 'asdos.',
        ];

        // Jika type valid, kembalikan prefixnya, kalau tidak 'unknown'
        return isset($prefixes[$this->attributes['type']]) ? $prefixes[$this->attributes['type']] : 'unknown';
    }

    public function isAsdos(): bool
    {
        return (int)($this->attributes['type'] ?? 0) === 2;
    }

    public function isDosenAktif(): bool
    {
        return (int)($this->attributes['type'] ?? 0) === 1;
    }

    public function pertemuanBertugas()
    {
        return $this->hasMany(\App\Models\Akademik\PertemuanKuliah::class, 'dosen_id');
    }

    // RELASI UNTUK DASHBOARD
    public function jadwalKuliah()
    {
        return $this->hasMany(JadwalKuliah::class, 'dosen_id');
    }

    public function mataKuliahPengampu1()
    {
        return $this->hasMany(MataKuliah::class, 'dosen1_id');
    }

    public function mataKuliahPengampu2()
    {
        return $this->hasMany(MataKuliah::class, 'dosen2_id');
    }

    public function mataKuliahPengampu3()
    {
        return $this->hasMany(MataKuliah::class, 'dosen3_id');
    }

    // METHOD UNTUK STATISTIK DASHBOARD
    public function getTotalMataKuliahAttribute()
    {
        return $this->mataKuliahPengampu1()->count() +
               $this->mataKuliahPengampu2()->count() +
               $this->mataKuliahPengampu3()->count();
    }

    public function getTotalMahasantriAttribute()
    {
        $jadwalIds = $this->jadwalKuliah()->pluck('id');

        // Hitung total mahasantri dari semua kelas yang diajar
        $totalMahasantri = 0;
        foreach ($jadwalIds as $jadwalId) {
            $jadwal = JadwalKuliah::find($jadwalId);
            if ($jadwal && $jadwal->kelas) {
                foreach ($jadwal->kelas as $kelas) {
                    $totalMahasantri += Mahasantri::where('kelas_id', $kelas->id)->count();
                }
            }
        }

        return $totalMahasantri;
    }

    public function getTugasPendingAttribute()
    {
        // Hitung nilai yang belum diinput untuk mata kuliah yang diampu
        $mataKuliahIds = collect();
        $mataKuliahIds = $mataKuliahIds->merge($this->mataKuliahPengampu1()->pluck('id'));
        $mataKuliahIds = $mataKuliahIds->merge($this->mataKuliahPengampu2()->pluck('id'));
        $mataKuliahIds = $mataKuliahIds->merge($this->mataKuliahPengampu3()->pluck('id'));

        return NilaiMahasiswa::whereIn('mata_kuliah_id', $mataKuliahIds)
                            ->whereNull('nilai_akhir')
                            ->count();
    }

    public function getJadwalHariIniAttribute()
    {
        $today = now()->format('l'); // Nama hari dalam bahasa Inggris
        $hariIndonesia = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];

        $hariIni = $hariIndonesia[$today] ?? 'Senin';

        return $this->jadwalKuliah()
                   ->with(['mataKuliah', 'kelas', 'waktuKuliah', 'ruang'])
                   ->where('hari', $hariIni)
                   ->orderBy('jam_mulai')
                   ->get();
    }

    public function getAllMataKuliah()
    {
        $mataKuliah = collect();
        $mataKuliah = $mataKuliah->merge($this->mataKuliahPengampu1);
        $mataKuliah = $mataKuliah->merge($this->mataKuliahPengampu2);
        $mataKuliah = $mataKuliah->merge($this->mataKuliahPengampu3);

        return $mataKuliah->unique('id');
    }

    // RELASI UNTUK DOSEN PENASEHAT
    public function mahasiswaBimbingan()
    {
        return $this->hasMany(Mahasantri::class, 'dosen_penasehat_id');
    }

    public function getTotalMahasiswaBimbinganAttribute()
    {
        if (array_key_exists('active_bimbingan_count', $this->attributes)) {
            return (int) $this->attributes['active_bimbingan_count'];
        }
        return $this->mahasiswaBimbingan()->where('type', 1)->count();
    }

    public function getIsPenasehatAttribute()
    {
        return $this->mahasiswaBimbingan()->where('type', 1)->exists();
    }

    // Removed dsn_stat accessors because dsn_stat column does not exist in database
    // public function getDsnStatAttribute($value)
    // {
    //     $dsnstats = [
    //         0 => 'Dosen Tidak Aktif',
    //         1 => 'Dosen Aktif',
    //     ];

    //     return isset($dsnstats[$value]) ? $dsnstats[$value] : 'Unknown';
    // }



    // WILL BE DELETED
    // Relasi Risalah Ilmiah & Munaqasyah
    public function tugasAkhirBimbingan1()
    {
        return $this->hasMany(\App\Models\Akademik\TugasAkhir::class, 'pembimbing_1_id');
    }

    public function tugasAkhirBimbingan2()
    {
        return $this->hasMany(\App\Models\Akademik\TugasAkhir::class, 'pembimbing_2_id');
    }

    public function bimbinganLogbooks()
    {
        return $this->hasMany(\App\Models\Akademik\BimbinganTugasAkhir::class, 'dosen_id');
    }

    public function penilaianMunaqasyahs()
    {
        return $this->hasMany(\App\Models\Akademik\PenilaianSidangMunaqasyah::class, 'dosen_id');
    }

    // Relasi & Helper Status Kaprodi
    public function programStudiKaprodi()
    {
        return $this->hasOne(\App\Models\Akademik\ProgramStudi::class, 'kaprodi_id');
    }

    public function getIsKaprodiAttribute(): bool
    {
        return $this->programStudiKaprodi()->exists();
    }

    public function getIsDospemAttribute(): bool
    {
        return $this->tugasAkhirBimbingan1()->exists() || $this->tugasAkhirBimbingan2()->exists();
    }

    public function getNamaDosenAttribute()
    {
        return $this->name;
    }

    public function getNamaLengkapGelarAttribute(): string
    {
        $nama = '';
        if ($this->title_front) {
            $nama .= trim($this->title_front) . ' ';
        }
        $nama .= trim($this->name);
        if ($this->title_behind) {
            $nama .= ', ' . trim($this->title_behind);
        }
        return $nama;
    }
}
