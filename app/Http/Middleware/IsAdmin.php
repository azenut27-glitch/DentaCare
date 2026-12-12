<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Humaharang at nagche-check ng incoming request bago papasukin sa protected admin route.
     * Pinapayagan lang ang naka-login na user na may `role === 'admin'`.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Chine-check kung hindi naka-login o hindi 'admin' ang role ng user
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            // Nagbabalik ng 403 Forbidden error at pinipigilan ang access sa page
            abort(403, 'Unauthorized. Admin access only.');
        }

        // Kapag valid na admin, pinapasa ang request papunta sa susunod na middleware o route/controller
        return $next($request);
    }
}