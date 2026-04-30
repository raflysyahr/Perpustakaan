<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckInstalled
{
    public function handle(Request $request, Closure $next)
    {
        $isSetupRoute = $request->is('setup*');

        // Kalau sudah di route setup → langsung lanjut, skip semua cek
        if ($isSetupRoute) {
            return $next($request);
        }

        // Cek apakah sudah pernah di-install
        $isInstalled = file_exists(storage_path('installed'));

        if (!$isInstalled) {
            return redirect('/setup');
        }

        // Cek apakah DB bisa diakses (tanpa query, hanya ping)
        try {
            \DB::connection()->getPdo();
        } catch (\Throwable $e) {
            // DB tidak bisa diakses → redirect ke setup
            return redirect('/setup');
        }

        return $next($request);
    }
}
