<?php

namespace App\Http\Controllers;

use App\Models\Flat;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class VisitorController extends Controller
{
   
    public function index()
    {
        $visitors = Visitor::with(['flat', 'user'])->latest()->paginate(15);
        return view('visitors.index', compact('visitors'));
    }

  
    public function create()
    {
        $flats = Flat::all();
        return view('resident.create-visitor-pass', compact('flats'));
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'visitor_name'   => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'vehicle_number' => 'nullable|string|max:50',
            'flat_id'        => 'nullable|exists:flats,id',
            'visit_date'     => 'required|date',
            'time_range'     => 'nullable|string|max:100',
            'purpose'        => 'nullable|string|max:255',
        ]);

        $passCode = $this->generateUniquePassCode();

        $visitDate = Carbon::parse($request->visit_date);
        $validFrom = $visitDate->copy()->startOfDay();
        $validUntil = $visitDate->copy()->endOfDay();

        $visitor = Visitor::create([
            'user_id'        => auth()->id(),
            'flat_id'        => $request->flat_id,
            'visitor_name'   => $request->visitor_name,
            'phone'          => $request->phone,
            'vehicle_number' => $request->vehicle_number,
            'gate_pass_code' => $passCode,
            'visit_date'     => $request->visit_date,
            'valid_from'     => $validFrom,
            'valid_until'    => $validUntil,
            'time_range'     => $request->time_range ?? 'Full Day',
            'purpose'        => $request->purpose ?? 'Guest Visit',
            'entry_type'     => 'Pre-Pass',
            'status'         => 'Approved',
        ]);

        return redirect()->route('visitor.show', $visitor->id)
            ->with('success', 'Visitor Gate Pass Created Successfully! Code: ' . $passCode);
    }

    
    public function storePublic(Request $request)
    {
        $request->validate([
            'visitor_name'   => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'vehicle_number' => 'nullable|string|max:50',
            'flat_id'        => 'nullable|exists:flats,id',
            'flat_number'    => 'nullable|string',
            'visit_date'     => 'nullable|date',
            'time_range'     => 'nullable|string|max:100',
            'purpose'        => 'nullable|string|max:255',
        ]);

        $flatId = $request->flat_id;
        if (!$flatId && $request->flat_number) {
            $flat = Flat::where('flat_number', $request->flat_number)->first();
            $flatId = $flat ? $flat->id : null;
        }

        if (!$flatId) {
            $firstFlat = Flat::first();
            $flatId = $firstFlat ? $firstFlat->id : null;
        }

        $passCode = $this->generateUniquePassCode();

        $rawVisitDate = $request->visit_date ?: now()->toDateString();
        $visitDate = Carbon::parse($rawVisitDate);
        $validFrom = $visitDate->copy()->startOfDay();
        $validUntil = $visitDate->copy()->endOfDay();

        $visitor = Visitor::create([
            'flat_id'        => $flatId,
            'visitor_name'   => $request->visitor_name,
            'phone'          => $request->phone,
            'vehicle_number' => $request->vehicle_number,
            'gate_pass_code' => $passCode,
            'visit_date'     => $rawVisitDate,
            'valid_from'     => $validFrom,
            'valid_until'    => $validUntil,
            'time_range'     => $request->time_range ?? 'Full Day',
            'purpose'        => $request->purpose ?? 'General Visit',
            'entry_type'     => 'Public',
            'status'         => 'Approved',
        ]);

        $visitor->load('flat');

        return redirect()->back()->with('public_pass', [
            'id'             => $visitor->id,
            'code'           => $visitor->gate_pass_code,
            'visitor_name'   => $visitor->visitor_name,
            'phone'          => $visitor->phone,
            'vehicle'        => $visitor->vehicle_number ?: 'None',
            'flat'           => optional($visitor->flat)->block_name ? (optional($visitor->flat)->block_name . ' - Flat ' . optional($visitor->flat)->flat_number) : ('Flat ' . optional($visitor->flat)->flat_number),
            'visit_date'     => Carbon::parse($visitor->visit_date)->format('d M Y'),
            'time_range'     => $visitor->time_range,
            'status'         => $visitor->status,
        ])->with('success', 'Gate Pass generated successfully! Present your QR Code or Pass Code at the gate entrance.');
    }

    
    public function show($id)
    {
        $visitor = Visitor::with(['flat', 'user'])->findOrFail($id);
        return view('visitors.show-pass', compact('visitor'));
    }

   
    public function approveWalkIn($id)
    {
        $visitor = Visitor::findOrFail($id);
        $visitor->update(['status' => 'Approved']);
        return redirect()->back()->with('success', 'Visitor entry approved!');
    }

  
    public function rejectWalkIn($id)
    {
        $visitor = Visitor::findOrFail($id);
        $visitor->update(['status' => 'Rejected']);
        return redirect()->back()->with('success', 'Visitor entry rejected.');
    }

    
    private function generateUniquePassCode(): string
    {
        do {
            $code = 'SS-' . strtoupper(Str::random(6));
        } while (Visitor::where('gate_pass_code', $code)->exists());

        return $code;
    }
}