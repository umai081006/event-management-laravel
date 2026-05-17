<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OrganizerMiddleware
{
    /**
     * Only allow users with role = 'organizer' or 'admin'.
     * Admin dapat mengakses semua yang bisa organizer akses.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! in_array($request->user()->role, ['admin', 'organizer'])) {
            abort(403, 'Akses ditolak. Hanya organizer yang diizinkan.');
        }

        return $next($request);
    }
}
