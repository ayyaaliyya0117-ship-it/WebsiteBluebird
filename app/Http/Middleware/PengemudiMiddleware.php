<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PengemudiMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || $request->user()->role !== 'pengemudi') {
            abort(403, 'Hanya pengemudi yang dapat mengisi testimoni.');
        }

        return $next($request);
    }
}
