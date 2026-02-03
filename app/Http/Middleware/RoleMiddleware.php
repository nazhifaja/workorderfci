<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        if (Auth::user()->role !== $role) {
            // Redirect to their own dashboard if wrong role
            if (Auth::user()->role === 'produksi') {
                return redirect('/produksi/dashboard');
            } elseif (Auth::user()->role === 'inventory') {
                return redirect('/inventory/dashboard');
            }
            return redirect('/login');
        }

        return $next($request);
    }
}
