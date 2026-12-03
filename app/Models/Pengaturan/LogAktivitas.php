<?php

namespace App\Models\Pengaturan;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasLogAktivitas;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LogAktivitas extends Model
{
    use SoftDeletes, HasLogAktivitas, HasFactory;
    
    protected $table = 'log_aktivitas';
    
    protected $fillable = [
        'user_id',
        'user_type',
        'action',
        'model_type',
        'model_id',
        'changes',
        'ip_address',
        'user_agent',
        'description'
    ];

    protected $casts = [
        'changes' => 'array'
    ];

    // Relationship dengan User (Polymorphic)
    public function user()
    {
        return $this->morphTo('user', 'user_type', 'user_id');
    }

    // Relationship dengan user yang membuat
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relationship dengan user yang mengupdate
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Relationship dengan user yang menghapus
    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    // Relationship dengan detail perubahan
    public function changesDetails()
    {
        return $this->hasMany(ActivityLogChange::class, 'activity_log_id');
    }

    // Scope untuk filter berdasarkan tipe user
    public function scopeByUserType($query, $type)
    {
        return $query->where('user_type', $type);
    }

    // Scope untuk filter berdasarkan aksi
    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    // Scope untuk filter berdasarkan model
    public function scopeByModel($query, $modelType)
    {
        return $query->where('model_type', $modelType);
    }

    // Scope untuk filter berdasarkan tanggal
    public function scopeByDate($query, $date)
    {
        return $query->whereDate('created_at', $date);
    }

    // Scope untuk filter berdasarkan range tanggal
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    // Accessor untuk mendapatkan perubahan dalam format yang lebih mudah dibaca
    public function getFormattedChangesAttribute()
    {
        $rawChanges = $this->getAttribute('changes');
        $changes = is_array($rawChanges) ? $rawChanges : [];
        $formatted = [];

        if ($this->action === 'update') {
            $oldMap = is_array($changes['old'] ?? null) ? $changes['old'] : [];
            $newMap = is_array($changes['new'] ?? null) ? $changes['new'] : [];
            $keys = array_unique(array_merge(array_keys($oldMap), array_keys($newMap)));
            foreach ($keys as $key) {
                $formatted[] = [
                    'field' => $key,
                    'old' => $oldMap[$key] ?? null,
                    'new' => $newMap[$key] ?? null,
                ];
            }
        } elseif ($this->action === 'create' && is_array($changes['new'] ?? null)) {
            foreach ($changes['new'] as $key => $value) {
                $formatted[] = [
                    'field' => $key,
                    'new' => $value,
                ];
            }
        } elseif ($this->action === 'delete' && is_array($changes['old'] ?? null)) {
            foreach ($changes['old'] as $key => $value) {
                $formatted[] = [
                    'field' => $key,
                    'old' => $value,
                ];
            }
        }

        return $formatted;
    }

    // Accessor untuk mendapatkan deskripsi aksi dalam bahasa Indonesia
    public function getActionDescriptionAttribute()
    {
        $descriptions = [
            'create' => 'Membuat',
            'update' => 'Mengubah',
            'delete' => 'Menghapus',
            'login' => 'Login',
            'login_failed' => 'Login Gagal',
            'logout' => 'Logout',
            'custom' => 'Aktivitas',
        ];

        return $descriptions[$this->action] ?? ucfirst($this->action);
    }

    // Accessor untuk mendapatkan tipe user dalam bahasa Indonesia (spesifik peran jika ada)
    public function getUserTypeDescriptionAttribute()
    {
        if ((int) $this->user_id === 0) {
            return 'Tamu / Tidak Dikenal';
        }

        if ($this->user_type === 'dosen' && $this->relationLoaded('user') && $this->user) {
            return (int) ($this->user->raw_type ?? 1) === 2 ? 'Asisten Dosen' : 'Dosen';
        }

        if ($this->user_type === 'user' && $this->relationLoaded('user') && $this->user && !empty($this->user->type)) {
            return (string) $this->user->type;
        }

        $types = [
            'user' => 'Administrator',
            'mahasiswa' => 'Mahasantri',
            'dosen' => 'Dosen',
            'pendaftar' => 'Pendaftar',
            'guest' => 'Tamu',
        ];

        return $types[$this->user_type] ?? ucfirst($this->user_type);
    }

    public function getModelLabelAttribute(): string
    {
        static $modelLabels = [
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
            'PertemuanKuliah' => 'Pertemuan & Absensi Kelas',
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

        if (empty($this->model_type)) {
            return '-';
        }

        $short = class_basename($this->model_type);
        return $modelLabels[$short] ?? $short;
    }

    public static function formatFieldLabel(string $field): string
    {
        static $fieldLabels = [
            'maintenance_mode' => 'Mode Pemeliharaan (Maintenance)',
            'maintenance_message' => 'Pesan Pemeliharaan',
            'enable_captcha' => 'CAPTCHA Login (Turnstile)',
            'email_verification_enabled' => 'Verifikasi Email',
            'require_email_verification_pmb' => 'Wajib Verifikasi Email PMB',
            'verification_code_length' => 'Panjang Kode Verifikasi',
            'verification_code_expiry_minutes' => 'Masa Berlaku Kode Verifikasi (Menit)',
            'max_verification_attempts' => 'Maksimal Percobaan Verifikasi',
            'wa_admin_payment_notification_enabled' => 'Notifikasi WA Pembayaran ke Admin',
            'wa_admin_krs_notification_enabled' => 'Notifikasi WA KRS ke Admin',
            'krs_locked' => 'Kunci Pengisian KRS',
            'krs_locked_semesters' => 'Semester KRS Terkunci',
            'krs_lock_message' => 'Pesan Kunci KRS',
            'krs_locked_at' => 'Waktu Penguncian KRS',
            'min_sks_risalah' => 'Minimal SKS Risalah',
            'school_name' => 'Nama Institusi / Kampus',
            'school_apps' => 'Nama Aplikasi',
            'school_email' => 'Email Kampus',
            'school_phone' => 'Telepon Kampus',
            'school_address' => 'Alamat Kampus',
            'school_logo_hori' => 'Logo Horizontal',
            'school_logo_vert' => 'Logo Vertikal',
            'signin_background_image' => 'Gambar Latar Login',
            'terminal_criteria_mode' => 'Mode Kriteria Terminal',
            'terminal_days_overdue' => 'Batas Hari Tunggakan Terminal',
            'terminal_unpaid_semesters' => 'Batas Semester Menunggak Terminal',
            'terminal_min_amount' => 'Minimal Tunggakan Terminal',
            'name' => 'Nama',
            'username' => 'Username',
            'email' => 'Email',
            'phone' => 'No. Telepon / WA',
            'title' => 'Judul',
            'status' => 'Status',
            'type' => 'Tipe / Peran',
            'is_active' => 'Status Aktif',
            'semester' => 'Semester',
            'sks' => 'Jumlah SKS',
            'amount' => 'Nominal',
            'total_amount' => 'Total Tagihan',
            'paid_amount' => 'Jumlah Dibayar',
            'remaining_amount' => 'Sisa Tagihan',
            'due_date' => 'Tanggal Jatuh Tempo',
            'tanggal' => 'Tanggal',
            'pertemuan_ke' => 'Pertemuan Ke',
            'kelompok' => 'Kelas',
            'mata_kuliah' => 'Mata Kuliah',
            'metode' => 'Metode Perkuliahan',
            'materi' => 'Topik / Materi',
            'hadir' => 'Jumlah Hadir',
            'sakit' => 'Jumlah Sakit',
            'izin' => 'Jumlah Izin',
            'alfa' => 'Jumlah Alfa',
            'deleted_absensi' => 'Catatan Hadir Dihapus',
            'login' => 'Akun yang Dicoba',
            'reason' => 'Penyebab',
        ];

        return $fieldLabels[$field] ?? ucwords(str_replace('_', ' ', $field));
    }

    public static function formatFieldValue(string $field, mixed $value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        $boolFields = [
            'maintenance_mode',
            'enable_captcha',
            'email_verification_enabled',
            'require_email_verification_pmb',
            'wa_admin_payment_notification_enabled',
            'wa_admin_krs_notification_enabled',
            'krs_locked',
            'is_active',
            'is_dosen_pengganti',
        ];

        if (is_bool($value) || in_array($field, $boolFields, true)) {
            $truthy = $value === true || $value === 1 || $value === '1' || $value === 'true';
            return $truthy ? 'Aktif' : 'Nonaktif';
        }

        if ($field === 'reason') {
            return match ($value) {
                'wrong_password' => 'Password salah',
                'account_not_found' => 'Akun tidak ditemukan',
                default => (string) $value,
            };
        }

        $currencyFields = ['amount', 'total_amount', 'paid_amount', 'remaining_amount', 'terminal_min_amount'];
        if (in_array($field, $currencyFields, true) && is_numeric($value)) {
            return 'Rp ' . number_format((float) $value, 0, ',', '.');
        }

        if (is_array($value)) {
            return empty($value) ? '-' : implode(', ', array_map(fn ($v) => is_scalar($v) ? (string) $v : json_encode($v, JSON_UNESCAPED_UNICODE), $value));
        }

        $str = trim((string) $value);
        if ((str_starts_with($str, '[') && str_ends_with($str, ']')) || (str_starts_with($str, '{') && str_ends_with($str, '}'))) {
            $decoded = json_decode($str, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return empty($decoded) ? '-' : implode(', ', array_map(fn ($v) => is_scalar($v) ? (string) $v : json_encode($v, JSON_UNESCAPED_UNICODE), $decoded));
            }
        }

        return $str;
    }
}
