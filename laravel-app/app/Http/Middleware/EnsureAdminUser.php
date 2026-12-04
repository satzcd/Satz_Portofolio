<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminUser
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_admin) {
            if ($request->expectsJson()) {
                abort(403, 'Administrator privileges required.');
            }

            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Administrator access is required.']);
        }

        return $next($request);
    }
}
