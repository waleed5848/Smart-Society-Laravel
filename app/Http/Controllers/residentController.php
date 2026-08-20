<?php

namespace App\Http\Controllers;

use App\Models\Amenity;
use App\Models\AmenityBooking;
use App\Models\Complaint;
use App\Models\EmergencyAlert;
use App\Models\EmergencyContact;
use App\Models\Notice;
use App\Models\Poll;
use App\Models\SocietyGuideline;
use App\Models\Visitor;
use App\Models\Vote;
use Illuminate\Http\Request;

class residentController extends Controller
{
    
    public function resident()
    {
        $userId = auth()->id();

        
        $activeEmergencyAlert = EmergencyAlert::where('is_active', true)->latest()->first();

        $pendingApprovals = Visitor::with('flat')
            ->where('status', 'Pending Approval')
            ->latest()
            ->get();

     
        $myPasses = Visitor::with('flat')
            ->where(function ($query) use ($userId) {
                $query->where('user_id', $userId)
                      ->orWhereNull('user_id');
            })
            ->latest()
            ->take(10)
            ->get();

       
        $amenities = Amenity::where('availability', true)->get();
        if ($amenities->isEmpty()) {
            (new \Database\Seeders\AmenitySeeder())->run();
            $amenities = Amenity::where('availability', true)->get();
        }

        $myAmenityBookings = AmenityBooking::with('amenity')
            ->where('resident_id', $userId)
            ->latest()
            ->get();

       
        $notices = Notice::latest()->take(10)->get();

        $activePolls = Poll::with(['options', 'votes'])
            ->where('is_active', true)
            ->latest()
            ->take(5)
            ->get();

        $userVotedPollIds = Vote::where('user_id', $userId)
            ->pluck('poll_option_id', 'poll_id')
            ->toArray();

        $emergencyContacts = EmergencyContact::all();
        $societyGuidelines = SocietyGuideline::all();

        
        $myComplaints = Complaint::with('assignedStaff')
            ->latest()
            ->take(10)
            ->get();

        return view('resident.resident-dashboard', compact(
            'activeEmergencyAlert',
            'pendingApprovals',
            'myPasses',
            'amenities',
            'myAmenityBookings',
            'notices',
            'activePolls',
            'userVotedPollIds',
            'emergencyContacts',
            'societyGuidelines',
            'myComplaints'
        ));
    }
}