<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!session()->has('user_id')) {
            return redirect()->route('login')
                ->with('error', 'Please log in to access the admin panel.');
        }

        $userRole = strtolower((string) session('user_role'));

        // Support both pipe-separated (role:admin|manager|cashier) and comma-separated formats
        $allowedRoles = [];
        foreach ($roles as $r) {
            foreach (explode('|', $r) as $part) {
                $allowedRoles[] = strtolower(trim($part));
            }
        }

        if (!in_array($userRole, $allowedRoles, true)) {
            abort(403, 'You do not have permission to access this page.');
        }

        return $next($request);
    }
}
