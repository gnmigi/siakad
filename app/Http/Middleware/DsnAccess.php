<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DsnAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  mixed ...$DosenDsnStat
     */
    public function handle(Request $request, Closure $next, ...$DosenDsnStat): Response
    {
        // Cek apakah pengguna sudah login
        if (auth()->guard('dosen')->check()) {
            $user = auth()->guard('dosen')->user();
            
            // Flatten and convert any arguments (handles both multiple params and comma-separated)
            $allowedTypes = [];
            foreach ($DosenDsnStat as $stat) {
                foreach (explode(',', (string)$stat) as $val) {
                    $allowedTypes[] = (int)trim($val);
                }
            }

            // Jika tipe pengguna cocok, izinkan lewat
            if (in_array((int)$user->raw_type, $allowedTypes)) {
                return $next($request);
            }

            return redirect()->route('error.access');
        }

        // Jika belum login, arahkan ke rute 'auth-login'
        return redirect()->route('auth.render-signin');
    }
}
