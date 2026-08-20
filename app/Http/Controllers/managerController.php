<?php

namespace App\Http\Controllers;

use App\Models\AmenityBooking;
use App\Models\Complaint;
use App\Models\EmergencyAlert;
use App\Models\EmergencyContact;
use App\Models\Flat;
use App\Models\MaintenanceBill;
use App\Models\Notice;
use App\Models\Poll;
use App\Models\SocietyGuideline;
use App\Models\User;
use Illuminate\Http\Request;

class managerController extends Controller
{
    
    public function manager()
    {
        $stats = [
            'residents'              => User::where('role', 'resident')->count(),
            'flats'                  => Flat::count(),
            'pendingComplaints'      => Complaint::where('status', 'Pending')->count(),
            'maintenanceBills'       => MaintenanceBill::count(),
            'pendingAmenityBookings' => AmenityBooking::where('status', 'Pending')->count(),
            'notices'                => Notice::count(),
            'polls'                  => Poll::where('is_active', true)->count(),
        ];

        $recentComplaints      = Complaint::with('assignedStaff')->latest()->take(5)->get();
        $recentBills           = MaintenanceBill::latest()->take(5)->get();
        $recentAmenityBookings = AmenityBooking::with(['amenity', 'resident'])->latest()->get();
        $notices               = Notice::latest()->take(5)->get();
        $activeEmergencyAlert  = EmergencyAlert::where('is_active', true)->latest()->first();
        $polls                 = Poll::with(['options', 'votes'])->latest()->take(3)->get();
        $staffUsers            = User::whereIn('role', ['staff', 'maintenance'])->get();
        $emergencyContacts     = EmergencyContact::latest()->get();
        $societyGuidelines     = SocietyGuideline::latest()->get();

        return view('manager.manager-dashboard', compact(
            'stats',
            'recentComplaints',
            'recentBills',
            'recentAmenityBookings',
            'notices',
            'activeEmergencyAlert',
            'polls',
            'staffUsers',
            'emergencyContacts',
            'societyGuidelines'
        ));
    }
}
