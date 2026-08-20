<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
    
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $userRole = strtolower(str_replace([' ', '-'], '_', auth()->user()->role ?? ''));

        
        $allowedRoles = collect($roles)->flatMap(function ($r) {
            return explode(',', $r);
        })->map(function ($r) {
            return strtolower(str_replace([' ', '-'], '_', trim($r)));
        })->toArray();

       
        if ($userRole === 'admin' || in_array($userRole, $allowedRoles, true)) {
            return $next($request);
        }

       
        if (in_array($userRole, ['guard', 'security_guard'], true)) {
            return redirect()->route('guard-dashboard')->with('error', 'Unauthorized access.');
        }
        if (in_array($userRole, ['staff', 'maintenance'], true)) {
            return redirect()->route('staff-dashboard')->with('error', 'Unauthorized access.');
        }
        if ($userRole === 'resident') {
            return redirect()->route('resident-dashboard')->with('error', 'Unauthorized access.');
        }
        if ($userRole === 'manager') {
            return redirect()->route('manager-dashboard')->with('error', 'Unauthorized access.');
        }

        return redirect()->route('admin-dashboard')->with('error', 'Unauthorized access.');
    }
}
