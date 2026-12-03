<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pengaturan\WebSetting;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\QueryException;
use Exception;

class PreventMultipleSetup
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            // Check if WebSetting exists and if there's already a super admin (type 0)
            $webSetting = WebSetting::first();
            $superAdmin = User::where('type', 0)->first();
            
            // If both WebSetting and super admin exist, prevent access to setup
            if ($webSetting && $superAdmin) {
                // If user is already logged in, redirect to their respective dashboard
                if (\Illuminate\Support\Facades\Auth::check() || \Illuminate\Support\Facades\Auth::guard('dosen')->check() || \Illuminate\Support\Facades\Auth::guard('mahasiswa')->check()) {
                    $user = \Illuminate\Support\Facades\Auth::user() ?: \Illuminate\Support\Facades\Auth::guard('dosen')->user() ?: \Illuminate\Support\Facades\Auth::guard('mahasiswa')->user();
                    $target = (isset($user->prefix) && \Illuminate\Support\Facades\Route::has($user->prefix . 'dashboard-render')) 
                        ? route($user->prefix . 'dashboard-render') 
                        : url('/');
                    return redirect($target);
                }

                return redirect()->route('auth.render-signin');
            }
        } catch (QueryException $e) {
            // If database error occurs, allow access to setup
            return $next($request);
        } catch (Exception $e) {
            // Handle any other exceptions, allow access to setup
            return $next($request);
        }

        return $next($request);
    }
}
