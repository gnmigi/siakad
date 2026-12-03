<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Database\QueryException;
use PDOException;

use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
        // $this->renderable(function (NotFoundHttpException $e, $request) {
        //     // Alert::error('Error', 'Halaman tidak ditemukan');

        //     return redirect()->route('error.notfound');
        //         // return response()->view('errors.404', [], 404);
        // });
        $this->renderable(function (QueryException $e, $request) {
            if (!file_exists(storage_path('installed'))) {
                return redirect()->route('root.welcome');
            }
            return null;
        });
        $this->renderable(function (PDOException $e, $request) {
            if (!file_exists(storage_path('installed'))) {
                return redirect()->route('root.welcome');
            }
            return null;
        });

        // Graceful handling for 419 Page Expired / CSRF Token Mismatch
        $this->renderable(function (\Illuminate\Session\TokenMismatchException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Sesi telah kedaluwarsa. Silakan muat ulang halaman.',
                    'csrf_token' => csrf_token(),
                ], 419);
            }

            return redirect()
                ->route('auth.render-signin')
                ->withInput($request->except('password', 'password_confirmation', '_token'))
                ->with('error', 'Sesi halaman telah kedaluwarsa karena terlalu lama tidak aktif. Silakan masukkan kata sandi Anda kembali.');
        });

        $this->renderable(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, $request) {
            if ($e->getStatusCode() === 419) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Sesi telah kedaluwarsa. Silakan muat ulang halaman.',
                        'csrf_token' => csrf_token(),
                    ], 419);
                }

                return redirect()
                    ->route('auth.render-signin')
                    ->withInput($request->except('password', 'password_confirmation', '_token'))
                    ->with('error', 'Sesi halaman telah kedaluwarsa karena terlalu lama tidak aktif. Silakan masukkan kata sandi Anda kembali.');
            }
            return null;
        });
    }
}
