<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminEmails = ['admin@example.com'];

        if (!auth()->check() || !in_array(auth()->user()->email, $adminEmails)) {
            abort(403);
        }

        return $next($request);
    }
}
