<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    
    public function create(): View
    {
        return view('auth.login');
    }

 
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $role = strtolower(str_replace([' ', '-'], '_', Auth::user()->role ?? ''));

        if ($role === 'admin') {
            return redirect()->route('admin-dashboard');
        } elseif ($role === 'manager') {
            return redirect()->route('manager-dashboard');
        } elseif ($role === 'resident') {
            return redirect()->route('resident-dashboard');
        } elseif ($role === 'guard' || $role === 'security_guard') {
            return redirect()->route('guard-dashboard');
        } elseif ($role === 'staff' || $role === 'maintenance') {
            return redirect()->route('staff-dashboard');
        } else {
            return redirect()->route('dashboard');
        }
    }

    
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
