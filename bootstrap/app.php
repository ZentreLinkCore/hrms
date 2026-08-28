<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withBroadcasting(
        __DIR__.'/../routes/channels.php',
        ['prefix' => 'api', 'middleware' => ['api', 'auth:sanctum']]
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->prepend(\App\Http\Middleware\HandleCorsMiddleware::class);
        $middleware->statefulApi();
        $middleware->validateCsrfTokens(except: [
            'api/*',
            'sanctum/csrf-cookie',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Throwable $e, $request) {
            // AuthenticationException doesn't implement HttpExceptionInterface,
            // so without this it would fall into the generic 500 handler below
            // and mask a plain "not logged in" as an unexpected server error.
            if ($e instanceof \Illuminate\Auth\AuthenticationException) {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'status' => 401,
                        'message' => 'Unauthenticated.',
                    ], 401);
                }
            }

            // Determine if it is a database connection or setup issue
            $isDatabaseError = false;
            if ($e instanceof \Illuminate\Database\QueryException || $e instanceof \PDOException) {
                $isDatabaseError = true;
            } else {
                $msg = strtolower($e->getMessage());
                if (str_contains($msg, 'database') || str_contains($msg, 'sqlstate') || str_contains($msg, 'connection refused') || str_contains($msg, 'unknown database') || (str_contains($msg, 'table') && str_contains($msg, 'not found'))) {
                    $isDatabaseError = true;
                }
            }

            if ($isDatabaseError) {
                // Log the database setup error with contextual info
                \Illuminate\Support\Facades\Log::error('Database offline/setup error: ' . $e->getMessage(), [
                    'url' => $request->fullUrl(),
                    'method' => $request->method(),
                    'ip' => $request->ip(),
                    'exception' => $e
                ]);

                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'status' => 'error',
                        'error_type' => 'server_error',
                        'message' => 'An unexpected server error occurred.',
                        'details' => config('app.debug') ? $e->getMessage() : null
                    ], 500);
                }

                return response()->view('errors.500', [
                    'exception' => $e,
                    'is_debug' => config('app.debug'),
                ], 500);
            }

            // Catch-all for non-HTTP 500 exceptions or general server errors
            if (!$e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface) {
                // Log the general 500 server error
                \Illuminate\Support\Facades\Log::error('Server error (500): ' . $e->getMessage(), [
                    'url' => $request->fullUrl(),
                    'method' => $request->method(),
                    'ip' => $request->ip(),
                    'exception' => $e
                ]);

                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'status' => 'error',
                        'error_type' => 'server_error',
                        'message' => 'An unexpected server error occurred.',
                        'details' => config('app.debug') ? $e->getMessage() : null
                    ], 500);
                }

                return response()->view('errors.500', [
                    'exception' => $e,
                    'is_debug' => config('app.debug'),
                ], 500);
            }
        });
    })->create();
