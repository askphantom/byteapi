<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Record not found.'
                ], 404);
            }
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) {

            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated.',
                    'error' => 'AUTHENTICATION_FAILED'
                ], 401);
            }

        });

        $exceptions->render(function (Throwable $e, Request $request) {
            
            // For API responses, you might return JSON
            if ($request->is('api/*')) {

                // Report exception if in production or log it for debugging
                if (config('app.env') === 'production') {
                    report($e);
                } 

                return response()->json([
                    'message' => 'Somthing went wrong.',
                    'status' => 500,
                    'error' => config('app.debug') ? $e->getMessage() : null,
                ], 500);
            }
        });

        $exceptions->report(function (Throwable $e) {
            // custom reporting...
            logger()->error('Application Exception', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
        });
    })->create();
