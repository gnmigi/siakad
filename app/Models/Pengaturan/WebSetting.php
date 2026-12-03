<?php

namespace App\Models\Pengaturan;
// USE SYSTEM
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasLogAktivitas;
// USE MODELS

class WebSetting extends Model
{
    use SoftDeletes, HasLogAktivitas;
    
    protected $table = 'web_settings';
    protected $guarded = [];

    protected $casts = [
        'maintenance_mode' => 'boolean',
        'enable_captcha' => 'boolean',
        'email_verification_enabled' => 'boolean',
        'require_email_verification_pmb' => 'boolean',
        'verification_code_length' => 'integer',
        'verification_code_expiry_minutes' => 'integer',
        'max_verification_attempts' => 'integer',
        'wa_admin_payment_notification_enabled' => 'boolean',
        'wa_admin_krs_notification_enabled' => 'boolean',
        'terminal_days_overdue' => 'integer',
        'terminal_unpaid_semesters' => 'integer',
        'terminal_min_amount' => 'decimal:2',
        'krs_locked' => 'boolean',
        'krs_locked_semesters' => 'array',
        'krs_locked_at' => 'datetime',
        'min_sks_risalah' => 'integer',
    ];

    /**
     * Check if KRS filling is locked by admin (optionally for specific semester)
     */
    public function isKrsLocked($semester = null): bool
    {
        if (!((bool) ($this->krs_locked ?? false))) {
            return false;
        }

        $lockedSemesters = $this->getLockedSemesters();
        // If no specific semesters are specified, lock applies to all semesters
        if (empty($lockedSemesters)) {
            return true;
        }

        // If a specific semester is passed, check if it's in the locked list
        if ($semester !== null) {
            return in_array((int) $semester, $lockedSemesters, true);
        }

        return true;
    }

    /**
     * Get list of locked semesters
     */
    public function getLockedSemesters(): array
    {
        $raw = $this->krs_locked_semesters;
        if (is_array($raw)) {
            return array_values(array_filter(array_map('intval', $raw)));
        }
        if (is_string($raw) && !empty($raw)) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return array_values(array_filter(array_map('intval', $decoded)));
            }
        }
        return [];
    }

    /**
     * Get human-readable label for locked semesters
     */
    public function getLockedSemestersLabel(): string
    {
        $semesters = $this->getLockedSemesters();
        if (empty($semesters)) {
            return 'Semua Semester';
        }
        sort($semesters);
        return 'Semester ' . implode(', ', $semesters);
    }

    /**
     * Get KRS lock message for students
     */
    public function getKrsLockMessage(): string
    {
        return $this->krs_lock_message ?: 'Silahkan tunggu sampai pemberitahuan bisa isi KRS.';
    }

    /**
     * Get terminal criteria configuration
     */
    public function getTerminalSettings()
    {
        return [
            'mode' => $this->terminal_criteria_mode ?? 'either',
            'days_overdue' => (int) ($this->terminal_days_overdue ?? 60),
            'unpaid_semesters' => (int) ($this->terminal_unpaid_semesters ?? 2),
            'min_amount' => (float) ($this->terminal_min_amount ?? 0),
        ];
    }

    public function getSchoolLogoHoriAttribute($value)
    {
        if (!$value) {
            return asset('logo.png');
        }
        
        // Use url() helper instead of asset() to ensure correct domain/port
        $storagePath = 'storage/images/logo/' . ($value == 'logo-hori.png' ? 'logo-hori.png' : $value);
        return url($storagePath);
    }
    
    public function getSchoolLogoVertAttribute($value)
    {
        return $value == 'logo-vert.png' ? asset('storage/images/logo/logo-vert.png') : asset('storage/images/logo/' . $value);
    }
    
    public function getSchoolLogoAttribute()
    {
        return $this->school_logo_vert ?: $this->school_logo_hori;
    }
    
    public function getSigninBackgroundImageAttribute($value)
    {
        if (!$value) {
            // Default fallback image
            return asset('storage/images/website/DSCF6566.jpg');
        }
        return asset('storage/images/signin/' . $value);
    }

    /**
     * Check if email verification is enabled for PMB
     */
    public function isEmailVerificationEnabled()
    {
        return $this->email_verification_enabled && $this->require_email_verification_pmb;
    }

    /**
     * Get verification code settings
     */
    public function getVerificationSettings()
    {
        return [
            'enabled' => $this->email_verification_enabled,
            'pmb_required' => $this->require_email_verification_pmb,
            'code_length' => $this->verification_code_length ?? 6,
            'expiry_minutes' => $this->verification_code_expiry_minutes ?? 10,
            'max_attempts' => $this->max_verification_attempts ?? 3,
        ];
    }

    /**
     * Get cached web settings to avoid redundant DB queries on every request
     */
    public static function getSettings()
    {
        return \Illuminate\Support\Facades\Cache::remember('app_web_settings', 86400, function () {
            return static::first() ?: new static();
        });
    }

    /**
     * Clear cached settings on update/delete
     */
    protected static function booted()
    {
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('app_web_settings');
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('app_web_settings');
        });
    }
}
