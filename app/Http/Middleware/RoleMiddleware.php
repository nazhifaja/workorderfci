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

        $userRole = strtolower(Auth::user()->role);
        $requiredRole = strtolower($role);

        if ($userRole !== $requiredRole) {
            // Redirect to their own dashboard if wrong role
            if ($userRole === 'produksi') {
                return redirect('/produksi/dashboard');
            } elseif ($userRole === 'inventory') {
                return redirect('/inventory/dashboard');
            }
            return redirect('/login');
        }

        return $next($request);
    }
}
