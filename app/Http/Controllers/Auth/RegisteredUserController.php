<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
   
    public function create(): View
    {
        return view('auth.register');
    }

    /**
   
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'resident',
        ]);

        event(new Registered($user));

        Auth::login($user);

        $role = strtolower(str_replace([' ', '-'], '_', Auth::user()->role ?? 'resident'));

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
}
