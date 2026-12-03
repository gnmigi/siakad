<?php

namespace App\Services;

use App\Models\Pengaturan\LogAktivitas;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class LogAktivitasService
{
    public static bool $muted = false;

    /**
     * Suppress automatic Eloquent activity logs within a callback (for derived/batch writes).
     */
    public static function withoutActivityLog(callable $callback)
    {
        $prev = self::$muted;
        self::$muted = true;
        try {
            return $callback();
        } finally {
            self::$muted = $prev;
        }
    }

    /**
     * Resolve currently authenticated actor across dosen, mahasiswa, and web guards.
     */
    public static function resolveAuthenticatedActor(): ?array
    {
        foreach (['dosen', 'mahasiswa', 'web'] as $guard) {
            if (Auth::guard($guard)->check()) {
                $actor = Auth::guard($guard)->user();
                return [
                    'user' => $actor,
                    'id' => $actor->id ?? null,
                    'type' => $guard === 'web' ? 'user' : $guard,
                ];
            }
        }

        return null;
    }

    /**
     * Write a clean explicit activity log entry across any active guard.
     */
    public static function logEntry(string $action, ?Model $model, string $description, array $changes = []): ?LogAktivitas
    {
        if (self::$muted) {
            return null;
        }

        $actor = self::resolveAuthenticatedActor();
        if (!$actor || empty($actor['id'])) {
            return null;
        }

        try {
            return LogAktivitas::create([
                'user_id' => $actor['id'],
                'user_type' => $actor['type'],
                'action' => $action,
                'model_type' => $model ? get_class($model) : null,
                'model_id' => $model ? ($model->getKey() ?? $model->id ?? null) : null,
                'changes' => !empty($changes) ? $changes : null,
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
                'description' => $description,
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Failed to write activity log: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Log aktivitas manual
     */
    public static function log($action, $model, $description = null)
    {
        $actor = self::resolveAuthenticatedActor();
        if (!$actor) {
            return null;
        }

        $changes = [];

        if ($action === 'update') {
            $changes = [
                'old' => array_intersect_key($model->getOriginal(), $model->getDirty()),
                'new' => $model->getDirty()
            ];
        } elseif ($action === 'create') {
            $changes = [
                'new' => $model->getAttributes()
            ];
        } elseif ($action === 'delete') {
            $changes = [
                'old' => $model->getOriginal()
            ];
        }

        if (!empty($changes)) {
            return LogAktivitas::create([
                'user_id' => $actor['id'],
                'user_type' => $actor['type'],
                'action' => $action,
                'model_type' => get_class($model),
                'model_id' => $model->id,
                'changes' => $changes,
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
                'description' => $description
            ]);
        }

        return null;
    }

    /**
     * Log aktivitas custom
     */
    public static function logCustom($description, $data = [])
    {
        $actor = self::resolveAuthenticatedActor();
        if (!$actor) {
            return null;
        }

        return LogAktivitas::create([
            'user_id' => $actor['id'],
            'user_type' => $actor['type'],
            'action' => 'custom',
            'model_type' => null,
            'model_id' => null,
            'changes' => $data,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'description' => $description
        ]);
    }

    /**
     * Get logs by user type
     */
    public static function getByUserType($type)
    {
        return LogAktivitas::byUserType($type)->latest()->get();
    }

    /**
     * Get logs by action
     */
    public static function getByAction($action)
    {
        return LogAktivitas::byAction($action)->latest()->get();
    }

    /**
     * Get logs by model
     */
    public static function getByModel($modelType)
    {
        return LogAktivitas::byModel($modelType)->latest()->get();
    }

    /**
     * Get logs by date range
     */
    public static function getByDateRange($startDate, $endDate)
    {
        return LogAktivitas::byDateRange($startDate, $endDate)->latest()->get();
    }

    /**
     * Log login/logout event
     */
    public static function logAuthEvent($user, $userType, $action, $description)
    {
        try {
            if (!$user) {
                return null;
            }

            return LogAktivitas::create([
                'user_id' => $user->id,
                'user_type' => $userType,
                'action' => $action,
                'model_type' => get_class($user),
                'model_id' => $user->id,
                'changes' => null,
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
                'description' => $description
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to log auth event: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Log failed login attempts (wrong password or unknown account) without storing credentials.
     */
    public static function logFailedLogin(string $loginIdentifier): ?LogAktivitas
    {
        try {
            $safeLogin = mb_substr(trim($loginIdentifier), 0, 100);
            if ($safeLogin === '') {
                return null;
            }

            $matched = null;
            $matchedType = 'user';

            if ($u = \App\Models\User::where('email', $safeLogin)->orWhere('username', $safeLogin)->orWhere('phone', $safeLogin)->first()) {
                $matched = $u;
                $matchedType = 'user';
            } elseif ($d = \App\Models\Dosen::where('email', $safeLogin)->orWhere('username', $safeLogin)->orWhere('phone', $safeLogin)->first()) {
                $matched = $d;
                $matchedType = 'dosen';
            } elseif ($m = \App\Models\Mahasantri::where('email', $safeLogin)->orWhere('username', $safeLogin)->orWhere('phone', $safeLogin)->orWhere('numb_nim', $safeLogin)->first()) {
                $matched = $m;
                $matchedType = 'mahasiswa';
            } elseif ($p = \App\Models\PMB\Pendaftar::where('email', $safeLogin)->orWhere('phone', $safeLogin)->orWhere('numb_reg', $safeLogin)->orWhere('code', $safeLogin)->first()) {
                $matched = $p;
                $matchedType = 'pendaftar';
            }

            $desc = $matched
                ? "Percobaan login gagal (password salah) untuk {$matched->name} ({$safeLogin})"
                : "Percobaan login gagal (akun tidak ditemukan): {$safeLogin}";

            return LogAktivitas::create([
                'user_id' => $matched ? $matched->id : 0,
                'user_type' => $matchedType,
                'action' => 'login_failed',
                'model_type' => $matched ? get_class($matched) : \App\Models\User::class,
                'model_id' => $matched ? $matched->id : 0,
                'changes' => [
                    'login' => $safeLogin,
                    'reason' => $matched ? 'wrong_password' : 'account_not_found',
                ],
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
                'description' => mb_substr($desc, 0, 240),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Failed to log failed login: ' . $e->getMessage());
            return null;
        }
    }
} 