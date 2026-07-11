<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        $allowed = explode('|', $roles);

        if (! $request->user() || ! in_array($request->user()->role, $allowed)) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
