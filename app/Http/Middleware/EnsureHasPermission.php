<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureHasPermission
{
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();

        if (! $user || ! $user->canAccessAdmin()) {
            abort(403, 'Administrative access required.');
        }

        foreach ($permissions as $slug) {
            if ($user->hasPermission(trim($slug))) {
                return $next($request);
            }
        }

        abort(403, 'You do not have permission to access this module.');
    }
}
