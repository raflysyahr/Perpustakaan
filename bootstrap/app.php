<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
        Route::middleware([])
            ->group(base_path('routes/setup.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->prepend(\App\Http\Middleware\CheckInstalled::class);
        $middleware->appendToGroup('web', \App\Http\Middleware\Localization::class);

        // Exclude /setup dari web middleware group
//        $middleware->excludeFromUrlPaths([
//            'setup',
//            'setup/*',
//        ]);



        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'user.role' => \App\Http\Middleware\UserRoleMiddleware::class,
            'localize' => \App\Http\Middleware\Localization::class,
        ]);
    })->withSchedule(function (Schedule $schedule) {
        $schedule->command('bookings:expire')->everyMinute();
    })->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Throwable $e, \Illuminate\Http\Request $request) {


            $dbErrors = [
                'No database selected',
                'Invalid catalog name',
                'Unknown database',
                'Base table or view not found',
                "Can't connect to MySQL",
                'Connection refused',
                'SQLSTATE',
            ];

            $isDbError = collect($dbErrors)
                ->contains(fn($keyword) => str_contains($e->getMessage(), $keyword));

            if ($isDbError && !$request->is('setup*')) {
                return redirect('/setup');
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => app()->environment('production')
                        ? 'Terjadi kesalahan pada server.'
                        : $e->getMessage(),
                ], 500);
            }
        });

        $exceptions->report(function (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error($e->getMessage());
        });
    })->create();
