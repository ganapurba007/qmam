<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTableMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->filled('table')) {
            session()->put('table', $request->table);
        }

        if (!session()->has('table')) {
            return redirect()->route('home')
                ->with('error', 'Please select a table or scan the QR code');
        }

        return $next($request);
    }
}
