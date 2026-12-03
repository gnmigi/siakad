<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

use Illuminate\Support\Facades\Route;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guardsToCheck = empty($guards) ? ['web', 'dosen', 'mahasiswa', 'pendaftar'] : $guards;

        foreach ($guardsToCheck as $guard) {
            if (Auth::guard($guard)->check()) {
                return $this->redirectToDashboard($guard ?: 'web');
            }
        }

        return $next($request);
    }

    /**
     * Redirect authenticated user to their role-specific dashboard.
     */
    protected function redirectToDashboard(string $guard): Response
    {
        switch ($guard) {
            case 'dosen':
                $dsn = Auth::guard('dosen')->user();
                if ($dsn && (int)($dsn->raw_type ?? 0) === 2) {
                    return redirect()->route('asdos.dashboard-render');
                }
                return redirect()->route('dosen.dashboard-render');

            case 'mahasiswa':
                $mhs = Auth::guard('mahasiswa')->user();
                if ($mhs && $mhs->raw_type == 3 && Route::has('alumni.dashboard-render')) {
                    return redirect()->route('alumni.dashboard-render');
                }
                if ($mhs && $mhs->raw_type == 0 && Route::has('camaba.dashboard-render')) {
                    return redirect()->route('camaba.dashboard-render');
                }
                return redirect()->route('mahasiswa.dashboard-render');

            case 'pendaftar':
                if (Route::has('camaba.dashboard-render')) {
                    return redirect()->route('camaba.dashboard-render');
                }
                return redirect('/camaba/dashboard');

            case 'web':
            default:
                $user = Auth::guard('web')->user();
                if ($user && !empty($user->prefix) && Route::has($user->prefix . 'dashboard-render')) {
                    return redirect()->route($user->prefix . 'dashboard-render');
                }
                return redirect(RouteServiceProvider::HOME);
        }
    }
}
