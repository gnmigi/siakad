<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class checkUser
{

    public function handle(Request $request, Closure $next, ...$userTypes): Response
    {
        // Cek apakah pengguna sudah login sebagai salah satu guard
        if (Auth::check() || Auth::guard('dosen')->check() || Auth::guard('mahasiswa')->check()) {
            $user = Auth::user() ?: Auth::guard('dosen')->user() ?: Auth::guard('mahasiswa')->user();

            // Web Administrator (Superadmin) SELALU diizinkan masuk ke semua departement!
            if (
                $user->type === 'Web Administrator' || 
                (isset($user->raw_type) && (int)$user->raw_type === 0) || 
                in_array($user->type, $userTypes, true)
            ) {
                return $next($request);
            }

            Alert::error('error', 'kamu tidak diizinkan masuk');

            // Redirect aman ke dashboard user jika ada agar tidak terjebak loop di back()
            if ($user && isset($user->prefix)) {
                $dashboardRoute = $user->prefix . 'dashboard-render';
                if (\Illuminate\Support\Facades\Route::has($dashboardRoute) && !request()->routeIs($dashboardRoute)) {
                    return redirect()->route($dashboardRoute);
                }
            }
            return back();
        }

        // Jika belum login, arahkan ke rute 'auth-login'
        return redirect()->route('auth.render-signin');
    }
}
