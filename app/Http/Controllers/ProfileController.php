<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
   
    public function edit(Request $request): View
    {
        $user = $request->user();
        $role = strtolower(str_replace([' ', '-'], '_', $user->role ?? 'resident'));

        $flat = null;
        $bills = collect();
        $complaints = collect();
        $bookings = collect();
        $visitors = collect();
        $gateLogs = collect();
        $assignedTickets = collect();
        $adminStats = [];

        if (in_array($role, ['resident'], true)) {
            $flat = \App\Models\Flat::where('user_id', $user->id)
                ->orWhere('owner_email', $user->email)
                ->first();

            $flatNo = $flat->flat_number ?? null;

            if ($flatNo) {
                $bills = \App\Models\MaintenanceBill::where('flat_no', $flatNo)->latest()->get();
                $complaints = \App\Models\Complaint::where('flat_no', $flatNo)->latest()->get();
            } else {
                $complaints = \App\Models\Complaint::latest()->take(5)->get();
            }

            $bookings = \App\Models\AmenityBooking::where('user_id', $user->id)->latest()->get();
            $visitors = \App\Models\Visitor::where('user_id', $user->id)->latest()->get();
        } elseif (in_array($role, ['guard', 'security_guard'], true)) {
            $gateLogs = \App\Models\GateLog::latest()->take(15)->get();
            $visitors = \App\Models\Visitor::latest()->take(15)->get();
        } elseif (in_array($role, ['staff', 'maintenance'], true)) {
            $assignedTickets = \App\Models\Complaint::where('assigned_to', $user->id)->latest()->get();
        } else {
          
            $adminStats = [
                'total_residents' => \App\Models\User::where('role', 'resident')->count(),
                'total_flats'     => \App\Models\Flat::count(),
                'total_complaints'=> \App\Models\Complaint::count(),
                'total_notices'   => \App\Models\Notice::count(),
                'total_bills'     => \App\Models\MaintenanceBill::count(),
            ];
        }

        return view('profile.edit', compact(
            'user',
            'role',
            'flat',
            'bills',
            'complaints',
            'bookings',
            'visitors',
            'gateLogs',
            'assignedTickets',
            'adminStats'
        ));
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

  
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
