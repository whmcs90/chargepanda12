<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class CheckInstallation
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 2. Check if DB is connected and migration table exists
        if (!$this->isInstalled()) {
            // Redirect to installer
            if (!$request->is('install*')) {
                return Redirect::to('/installer');
            }
        }

        return $next($request);
    }

    private function isInstalled(): bool
    {
        try {
            // If DB connection fails, catch the exception
            if (!Schema::hasTable('migrations')) {
                return false;
            }
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
