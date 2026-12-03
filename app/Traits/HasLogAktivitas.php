<?php

namespace App\Traits;

use App\Models\Pengaturan\LogAktivitas;
use App\Services\LogAktivitasService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pengaturan\ActivityLogChange;
use App\Jobs\ProcessActivityLog;

trait HasLogAktivitas
{
    protected static function bootHasLogAktivitas()
    {
        static::created(function ($model) {
            static::logAktivitas($model, 'create');
        });

        static::updated(function ($model) {
            static::logAktivitas($model, 'update');
        });

        static::deleted(function ($model) {
            static::logAktivitas($model, 'delete');
        });
    }

    protected static function getClientIp()
    {
        $ip = null;
        
        if (isset($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
        } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (isset($_SERVER['HTTP_X_REAL_IP'])) {
            $ip = $_SERVER['HTTP_X_REAL_IP'];
        } elseif (isset($_SERVER['REMOTE_ADDR'])) {
            $ip = $_SERVER['REMOTE_ADDR'];
        }

        return $ip;
    }

    protected static function logAktivitas($model, $action)
    {
        if (LogAktivitasService::$muted || $model instanceof LogAktivitas || get_class($model) === 'App\Models\Pengaturan\LogAktivitas') {
            return;
        }

        if (method_exists($model, 'shouldLogAktivitas') && !$model->shouldLogAktivitas($action)) {
            return;
        }

        $authenticatedUser = null;
        $authenticatedUserId = null;
        $authenticatedUserType = 'guest';

        $guardsToCheck = ['mahasiswa', 'dosen', 'web'];

        foreach ($guardsToCheck as $guardName) {
            if (Auth::guard($guardName)->check()) {
                $authenticatedUser = Auth::guard($guardName)->user();
                $authenticatedUserId = $authenticatedUser->id ?? null;
                $authenticatedUserType = $guardName;
                if ($authenticatedUserType === 'web') {
                    $authenticatedUserType = 'user';
                }
                break;
            }
        }

        if ($authenticatedUser === null) {
            return;
        }

        $changesToLog = [];

        $ignoredFields = ['password', 'remember_token', 'code', 'mhs_code', 'verify_token', 'google_token', 'google_refresh_token'];

        if ($action === 'update') {
            $dirty = $model->getDirty();
            $original = $model->getOriginal();
            
            $attributesToLog = [];
            if ($model->getGuarded() === []) {
                foreach ($dirty as $key => $value) {
                    if (!in_array($key, $ignoredFields)) {
                        $attributesToLog[$key] = $value;
                    }
                }
            } else {
                $fillable = $model->getFillable();
                 foreach ($dirty as $key => $value) {
                     if (in_array($key, $fillable) && !in_array($key, $ignoredFields)) {
                           $attributesToLog[$key] = $value;
                     }
                 }
            }
            
            foreach ($attributesToLog as $key => $newValue) {
                $oldValue = $original[$key] ?? null;

                if ($oldValue != $newValue) {
                     $changesToLog[] = [
                        'field_name' => $key,
                        'old_value' => is_array($oldValue) ? json_encode($oldValue) : $oldValue,
                        'new_value' => is_array($newValue) ? json_encode($newValue) : $newValue,
                     ];
                }
            }

        } elseif ($action === 'create') {
             $attributesToLog = [];
             if ($model->getGuarded() === []) {
                  $attributesToLog = $model->getAttributes();
             } else {
                 $attributesToLog = array_intersect_key(
                     $model->getAttributes(),
                     array_flip($model->getFillable())
                 );
             }
             
              foreach ($attributesToLog as $key => $newValue) {
                  if (!in_array($key, $ignoredFields) && !in_array($key, [$model->getCreatedAtColumn(), $model->getUpdatedAtColumn(), $model->getDeletedAtColumn(), 'created_by', 'updated_by', 'deleted_by'])) {
                      $changesToLog[] = [
                          'field_name' => $key,
                          'old_value' => null,
                          'new_value' => is_array($newValue) ? json_encode($newValue) : $newValue,
                      ];
                  }
              }

        } elseif ($action === 'delete') {
             $attributesToLog = [];
              if ($model->getGuarded() === []) {
                  $attributesToLog = $model->getOriginal();
              } else {
                 $attributesToLog = array_intersect_key(
                     $model->getOriginal(),
                     array_flip($model->getFillable())
                 );
             }

             foreach ($attributesToLog as $key => $oldValue) {
                  if (!in_array($key, $ignoredFields) && !in_array($key, [$model->getCreatedAtColumn(), $model->getUpdatedAtColumn(), $model->getDeletedAtColumn(), 'created_by', 'updated_by', 'deleted_by'])) {
                       $changesToLog[] = [
                           'field_name' => $key,
                           'old_value' => is_array($oldValue) ? json_encode($oldValue) : $oldValue,
                           'new_value' => null,
                       ];
                   }
               }
        }

        if (!empty($changesToLog)) {
            $modelId = method_exists($model, 'getKey') ? $model->getKey() : ($model->getAttribute('id') ?? null);

            ProcessActivityLog::dispatch(
                $authenticatedUserId,
                $authenticatedUserType,
                $action,
                get_class($model),
                $modelId,
                $changesToLog,
                static::getClientIp(),
                Request::userAgent(),
                static::getLogDescription($model, $action, $changesToLog)
            );
        }
    }

    protected static function getLogDescription($model, $action, array $changesToLog = [])
    {
        $modelLabels = [
            'PaymentTransaction' => 'Transaksi Pembayaran',
            'TagihanKuliah' => 'Tagihan Kuliah',
            'TagihanKuliahGroup' => 'Grup Tagihan Kuliah',
            'BillingTemplate' => 'Template Tagihan',
            'PaymentVerification' => 'Verifikasi Pembayaran',
            'PaymentMethod' => 'Metode Pembayaran',
            'BankAccount' => 'Rekening Bank',
            'Saldo' => 'Catatan Saldo',
            'Mahasantri' => 'Data Mahasantri',
            'Dosen' => 'Data Dosen / Asdos',
            'User' => 'Akun Admin / Staff',
            'Fakultas' => 'Fakultas',
            'MataKuliah' => 'Mata Kuliah',
            'ProgramStudi' => 'Program Studi',
            'TakhassusProgramStudi' => 'Program Studi Takhassus',
            'TahunAkademik' => 'Tahun Akademik',
            'Kurikulum' => 'Kurikulum',
            'Kelas' => 'Kelas',
            'JenisKelas' => 'Jenis Kelas',
            'WaktuKuliah' => 'Waktu Kuliah',
            'JadwalKuliah' => 'Jadwal Kuliah',
            'KrsMahasiswa' => 'KRS Mahasantri',
            'MahasiswaBeasiswa' => 'Beasiswa Mahasantri',
            'Absensi' => 'Absensi Pegawai',
            'Barang' => 'Data Barang',
            'Gedung' => 'Gedung',
            'InventarisBarang' => 'Inventaris Barang',
            'KategoriBarang' => 'Kategori Barang',
            'MutasiBarang' => 'Mutasi Barang',
            'PengadaanBarang' => 'Pengadaan Barang',
            'Ruang' => 'Ruang',
            'DokumenPMB' => 'Dokumen PMB',
            'Pendaftar' => 'Data Pendaftar PMB',
            'GelombangPendaftaran' => 'Gelombang Pendaftaran',
            'WebSetting' => 'Pengaturan Sistem',
            'Berita' => 'Berita',
            'Pengumuman' => 'Pengumuman',
            'Galeri' => 'Galeri',
            'GaleriFoto' => 'Foto Galeri',
            'Kategori' => 'Kategori Publikasi',
        ];

        $classShort = class_basename($model);
        $label = $modelLabels[$classShort] ?? $classShort;

        $verb = match ($action) {
            'create' => 'Menambahkan',
            'update' => 'Mengubah',
            'delete' => 'Menghapus',
            default => ucfirst($action),
        };

        $subjectParts = [];
        foreach (['transaction_code', 'name', 'nama', 'title', 'judul', 'desc', 'numb_nim', 'nim', 'code'] as $attr) {
            $val = $model->getAttribute($attr);
            if (!empty($val) && is_scalar($val)) {
                $subjectParts[] = trim((string) $val);
                if (count($subjectParts) >= 2) {
                    break;
                }
            }
        }

        if ($classShort === 'PaymentTransaction') {
            $mhsName = $model->relationLoaded('mahasiswa') ? ($model->mahasiswa->name ?? null) : null;
            $amt = $model->getAttribute('paid_amount') ?: $model->getAttribute('total_amount') ?: $model->getAttribute('amount');
            if ($mhsName) {
                $subjectParts[] = $mhsName;
            }
            if ($amt !== null && (float) $amt > 0) {
                $subjectParts[] = 'Rp ' . number_format((float) $amt, 0, ',', '.');
            }
            if (!empty($model->getAttribute('status'))) {
                $subjectParts[] = '[' . $model->getAttribute('status') . ']';
            }
        } elseif ($classShort === 'KrsMahasiswa') {
            $mhsName = $model->relationLoaded('mahasiswa') ? ($model->mahasiswa->name ?? null) : null;
            $sem = $model->getAttribute('semester');
            if ($mhsName) {
                $subjectParts[] = $mhsName;
            }
            if ($sem) {
                $subjectParts[] = 'Semester ' . $sem;
            }
        }

        $desc = trim($verb . ' ' . $label . (!empty($subjectParts) ? ': ' . implode(' — ', array_unique($subjectParts)) : ''));

        return mb_substr($desc, 0, 240);
    }

    public function activityLogs()
    {
        return $this->morphMany(LogAktivitas::class, 'model', 'model_type', 'model_id');
    }

    public function recentActivity($limit = 10)
    {
        return LogAktivitas::where('user_id', $this->id)
            ->select(['id', 'user_id', 'user_type', 'action', 'model_type', 'model_id', 'description', 'created_at'])
            ->with('changesDetails')
            ->latest()
            ->take($limit)
            ->get();
    }
} 