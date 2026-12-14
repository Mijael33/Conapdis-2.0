<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Session\TokenMismatchException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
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
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            if (config('sentry.dsn')) {
                try {
                    $id = \Sentry\captureException($e);
                    if (!$id) {
                        \Log::debug('Sentry no devolvió event_id para excepción: '.get_class($e));
                    }
                } catch (\Throwable $t) {
                    // Silenciar errores de reporte Sentry
                }
            }
        });
    }

/*     public function register(): void
{
    $this->reportable(function (Throwable $e) {
        Integration::captureUnhandledException($e);
    });
} */

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $e)
    {
        // Manejo amistoso para 419 (Token CSRF expirado)
        if ($e instanceof TokenMismatchException) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'La sesión ha expirado. Actualiza la página e inténtalo de nuevo.'
                ], 419);
            }

            return redirect()
                ->back()
                ->withInput($request->except(['password', 'current_password', 'password_confirmation']))
                ->with('status', 'Tu sesión expiró por inactividad. Por favor, vuelve a intentarlo.');
        }

        return parent::render($request, $e);
    }
}
