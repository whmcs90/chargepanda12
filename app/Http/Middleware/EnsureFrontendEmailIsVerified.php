<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureFrontendEmailIsVerified
{
    /**
     * Redirect signed-in storefront users to the verification notice until their email is verified.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user || setting('email_verification') !== 'on') {
            return $next($request);
        }

        if (method_exists($user, 'hasRole') && $user->hasRole('administrator')) {
            return $next($request);
        }

        if ($user->hasVerifiedEmail()) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            abort(403, __('auth.Your email address is not verified.'));
        }

        return redirect()->route('verification.notice');
    }
}
