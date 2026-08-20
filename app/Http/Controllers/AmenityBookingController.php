<?php

namespace App\Http\Controllers;

use App\Models\Amenity;
use App\Models\AmenityBooking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AmenityBookingController extends Controller
{
  
    public function create()
    {
        $amenities = Amenity::where('availability', true)->get();
        if ($amenities->isEmpty()) {
            (new \Database\Seeders\AmenitySeeder())->run();
            $amenities = Amenity::where('availability', true)->get();
        }
        return view('amenities.book', compact('amenities'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'amenity_id'   => 'required|exists:amenities,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time'   => 'required',
            'end_time'     => 'required|after:start_time',
            'notes'        => 'nullable|string|max:500',
        ]);

        $amenityId   = $request->amenity_id;
        $bookingDate = $request->booking_date;
        $startTime   = $request->start_time;
        $endTime     = $request->end_time;
        $notes       = $request->notes;

        // Past time validation check for today's bookings
        $requestedStartDateTime = Carbon::parse("{$bookingDate} {$startTime}");
        if ($requestedStartDateTime->isPast()) {
            return back()->withErrors(['start_time' => 'You cannot book a time slot in the past.'])->withInput();
        }

        // Transaction conflict check (excluding Cancelled & Rejected bookings)
        return DB::transaction(function () use ($amenityId, $bookingDate, $startTime, $endTime, $notes) {
            $isConflict = AmenityBooking::where('amenity_id', $amenityId)
                ->where('booking_date', $bookingDate)
                ->whereNotIn('status', ['Cancelled', 'Rejected'])
                ->where(function ($query) use ($startTime, $endTime) {
                    $query->where('start_time', '<', $endTime)
                          ->where('end_time', '>', $startTime);
                })
                ->lockForUpdate()
                ->exists();

            if ($isConflict) {
                return back()->withErrors(['conflict' => 'Facility is already booked for this time slot. Please choose another time slot.'])->withInput();
            }

            AmenityBooking::create([
                'amenity_id'   => $amenityId,
                'resident_id'  => auth()->id(),
                'booking_date' => $bookingDate,
                'start_time'   => $startTime,
                'end_time'     => $endTime,
                'status'       => 'Pending',
                'notes'        => $notes,
            ]);

            return back()->with('success', 'Amenity booking request submitted successfully! Pending approval by Admin.');
        });
    }

    
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Approved,Rejected,Cancelled',
        ]);

        $booking = AmenityBooking::findOrFail($id);

        
        if ($request->status === 'Approved') {
            $isConflict = AmenityBooking::where('amenity_id', $booking->amenity_id)
                ->where('booking_date', $booking->booking_date)
                ->where('id', '!=', $booking->id)
                ->where('status', 'Approved')
                ->where(function ($query) use ($booking) {
                    $query->where('start_time', '<', $booking->end_time)
                          ->where('end_time', '>', $booking->start_time);
                })
                ->exists();

            if ($isConflict) {
                return back()->withErrors(['conflict' => 'Cannot approve: another booking is already approved for this time slot.']);
            }
        }

        $booking->update([
            'status' => $request->status,
        ]);

        $statusText = strtolower($request->status);
        return back()->with('success', "Amenity booking request has been {$statusText}.");
    }

    
    public function cancel($id)
    {
        $booking = AmenityBooking::where('id', $id)
            ->where(function ($query) {
                $query->where('resident_id', auth()->id())
                      ->orWhereRaw('? = ?', [auth()->user()->role ?? '', 'admin']);
            })
            ->firstOrFail();

        $booking->update([
            'status' => 'Cancelled',
        ]);

        return back()->with('success', 'Amenity booking has been cancelled.');
    }
}