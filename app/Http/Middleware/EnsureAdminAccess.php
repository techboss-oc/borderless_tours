<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->guest(route('admin.login'));
        }

        $user = $request->user();

        if (! $user || ! $user->canAccessAdmin()) {
            $wasInactive = $user && ! $user->is_active;

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($wasInactive) {
                return redirect()->route('admin.login')->withErrors([
                    'email' => 'Your account has been deactivated. Please contact an administrator.',
                ]);
            }

            abort(403, 'You do not have administrative access.');
        }

        return $next($request);
    }
}
