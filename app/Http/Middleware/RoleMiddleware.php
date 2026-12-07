<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (
            ! $user ||
            ! $user->is_active ||
            ! in_array($user->role, $roles)
        ) {
            abort(403, 'Unauthorized access.');
        }

        if (! $user->last_active_at || $user->last_active_at->lt(now()->subMinutes(5))) {
            $user->forceFill([
                'last_active_at' => now()
            ])->saveQuietly();
        }

        return $next($request);

    }
}
