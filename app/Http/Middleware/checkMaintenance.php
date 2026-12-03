<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengaturan\WebSetting;

class checkMaintenance
{
    /**
     * Whitelisted route names that can always be accessed during maintenance.
     */
    protected array $whitelistedRoutes = [
        'auth.render-signin',
        'auth.handle-signin',
        'auth.handle-logout',
        'logout',
    ];

    /**
     * Whitelisted URL paths/patterns that bypass maintenance check.
     */
    protected array $whitelistedPaths = [
        'signin',
        'logout',
        'api/wa/*',
        'webhook/*',
        'payment/*',
        'storage/*',
        'dashboard/*',
    ];

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Ambil setting website (menggunakan cache)
        $webs = WebSetting::getSettings();

        // Jika maintenance mode tidak aktif, lanjutkan request tanpa hambatan
        if (!$webs || empty($webs->maintenance_mode)) {
            return $next($request);
        }

        // 2. Cek apakah route atau URL saat ini masuk dalam whitelist
        foreach ($this->whitelistedRoutes as $routeName) {
            if ($request->routeIs($routeName)) {
                return $next($request);
            }
        }

        foreach ($this->whitelistedPaths as $pathPattern) {
            if ($request->is($pathPattern)) {
                return $next($request);
            }
        }

        // 3. Cek apakah user yang login memiliki hak akses bypass (Web Administrator / IT)
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();

            $rawType = isset($user->raw_type) ? (int)$user->raw_type : -1;
            $typeName = $user->type ?? '';

            // Tipe 0 = Web Administrator, Tipe 4 = Departement Infrastruktur & IT
            if (
                $rawType === 0 || 
                $rawType === 4 || 
                $typeName === 'Web Administrator' || 
                $typeName === 'Departement Infrastruktur & IT'
            ) {
                return $next($request);
            }
        }

        // 4. Jika request berupa JSON atau AJAX API
        if ($request->expectsJson() || $request->isXmlHttpRequest()) {
            return response()->json([
                'status'  => 'maintenance',
                'code'    => 503,
                'message' => 'Sistem sedang dalam pemeliharaan berkala (Maintenance Mode). Silakan coba beberapa saat lagi.',
            ], 503);
        }

        // 5. Tampilkan Halaman 503 Maintenance Mode
        return response()->view('errors.503', [
            'webs' => $webs,
        ], 503);
    }
}
