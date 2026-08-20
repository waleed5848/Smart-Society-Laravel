<?php

namespace App\Http\Controllers;

use App\Models\Flat;
use App\Models\GateLog;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class guardController extends Controller
{
   
    public function guard()
    {
        $today = Carbon::today();

        $stats = [
            'todayVisitors' => Visitor::whereDate('created_at', $today)
                ->orWhereDate('visit_date', $today)
                ->count(),
            'insideSociety' => Visitor::where('status', 'Inside')->count(),
            'expectedVisitors' => Visitor::whereIn('status', ['Approved', 'Pending Approval'])
                ->where(function ($q) use ($today) {
                    $q->whereDate('visit_date', '>=', $today)
                      ->orWhereNull('visit_date');
                })
                ->count(),
            'totalVisitors' => Visitor::count(),
        ];

        $recentVisitors = Visitor::with('flat')->latest()->take(10)->get();
        $pendingApprovals = Visitor::with('flat')->where('status', 'Pending Approval')->latest()->get();

        return view('guard.guard-dashboard', compact('stats', 'recentVisitors', 'pendingApprovals'));
    }

    
    public function scan(Request $request)
    {
        $passCode = $request->query('code');
        $visitor = null;
        $message = null;
        $isValid = false;

        if ($passCode) {
            $passCode = strtoupper(trim($passCode));
            $visitor = Visitor::with(['flat', 'user'])->where('gate_pass_code', $passCode)->first();

            if (!$visitor) {
                $message = "Invalid Gate Pass Code '{$passCode}'. No record found.";
            } else {
                if ($visitor->status === 'Exited') {
                    $message = "Gate Pass '{$passCode}' has already been used and exited.";
                } elseif ($visitor->status === 'Rejected') {
                    $message = "Gate Pass '{$passCode}' was REJECTED by resident.";
                } elseif ($visitor->status === 'Pending Approval') {
                    $message = "Gate Pass '{$passCode}' is PENDING RESIDENT APPROVAL.";
                } elseif ($visitor->status === 'Inside') {
                    $isValid = true;
                    $message = "Visitor is currently INSIDE society. You can mark exit.";
                } else {
                    $isValid = true;
                    $message = "Gate Pass is VALID! Allow Entry.";
                }
            }
        }

        return view('guard.scan', compact('visitor', 'passCode', 'message', 'isValid'));
    }

   
    public function verifyPass(Request $request)
    {
        $code = strtoupper(trim($request->input('code')));
        $visitor = Visitor::with(['flat', 'user'])->where('gate_pass_code', $code)->first();

        if (!$visitor) {
            return response()->json([
                'success' => false,
                'message' => "Invalid Pass Code. No record found."
            ], 444);
        }

        return response()->json([
            'success' => true,
            'visitor' => [
                'id'             => $visitor->id,
                'code'           => $visitor->gate_pass_code,
                'visitor_name'   => $visitor->visitor_name,
                'phone'          => $visitor->phone,
                'vehicle_number' => $visitor->vehicle_number ?? 'N/A',
                'flat_name'      => optional($visitor->flat)->block_name . ' - ' . optional($visitor->flat)->flat_number,
                'resident_name'  => optional($visitor->user)->name ?? 'Resident',
                'visit_date'     => optional($visitor->visit_date)->format('d M Y') ?? 'Today',
                'time_range'     => $visitor->time_range ?? 'Full Day',
                'status'         => $visitor->status,
                'valid'          => in_array($visitor->status, ['Approved', 'Inside']),
            ]
        ]);
    }

    
    public function allowEntry(Request $request, $id)
    {
        $visitor = Visitor::findOrFail($id);
        $visitor->update(['status' => 'Inside']);

        GateLog::create([
            'visitor_id' => $visitor->id,
            'guard_id'   => auth()->id(),
            'gate_name'  => $request->input('gate_name', 'Main Gate'),
            'entry_time' => now(),
            'status'     => 'Entered',
            'notes'      => 'Gate Pass verified and entry granted.',
        ]);

        return redirect()->route('guard.scan', ['code' => $visitor->gate_pass_code])
            ->with('success', "Entry ALLOWED for visitor {$visitor->visitor_name} (Flat " . optional($visitor->flat)->flat_number . "). Gate log recorded.");
    }

    
    public function markExit(Request $request, $id)
    {
        $visitor = Visitor::findOrFail($id);
        $visitor->update(['status' => 'Exited']);

        $gateLog = GateLog::where('visitor_id', $visitor->id)
            ->whereNull('exit_time')
            ->latest()
            ->first();

        if ($gateLog) {
            $gateLog->update([
                'exit_time' => now(),
                'status'    => 'Exited',
            ]);
        } else {
            GateLog::create([
                'visitor_id' => $visitor->id,
                'guard_id'   => auth()->id(),
                'gate_name'  => $request->input('gate_name', 'Main Gate'),
                'exit_time'  => now(),
                'status'     => 'Exited',
                'notes'      => 'Visitor exited society.',
            ]);
        }

        return redirect()->route('guard.scan', ['code' => $visitor->gate_pass_code])
            ->with('success', "Exit MARKED for visitor {$visitor->visitor_name}.");
    }

   
    public function walkInCreate()
    {
        $flats = Flat::all();
        return view('guard.walk-in', compact('flats'));
    }

    
    public function walkInStore(Request $request)
    {
        $request->validate([
            'visitor_name'   => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'vehicle_number' => 'nullable|string|max:50',
            'flat_id'        => 'required|exists:flats,id',
            'purpose'        => 'nullable|string|max:255',
            'action_type'    => 'required|in:direct_entry,request_approval',
        ]);

        $passCode = 'SS-' . strtoupper(Str::random(6));

        $status = $request->action_type === 'direct_entry' ? 'Inside' : 'Pending Approval';

        $visitor = Visitor::create([
            'flat_id'        => $request->flat_id,
            'visitor_name'   => $request->visitor_name,
            'phone'          => $request->phone,
            'vehicle_number' => $request->vehicle_number,
            'gate_pass_code' => $passCode,
            'visit_date'     => now()->toDateString(),
            'valid_from'     => now(),
            'valid_until'    => now()->endOfDay(),
            'time_range'     => 'Walk-in',
            'purpose'        => $request->purpose ?? 'Walk-in Visitor',
            'entry_type'     => 'Walk-In',
            'status'         => $status,
        ]);

        if ($request->action_type === 'direct_entry') {
            GateLog::create([
                'visitor_id' => $visitor->id,
                'guard_id'   => auth()->id(),
                'gate_name'  => 'Main Gate',
                'entry_time' => now(),
                'status'     => 'Entered',
                'notes'      => 'Walk-in direct entry authorized by guard.',
            ]);

            return redirect()->route('guard-dashboard')
                ->with('success', "Walk-in visitor {$visitor->visitor_name} logged & allowed entry. Code: {$passCode}");
        }

        return redirect()->route('guard-dashboard')
            ->with('success', "Approval request sent to resident for walk-in visitor {$visitor->visitor_name}. Pass Code: {$passCode}");
    }

    
    public function gateLogs(Request $request)
    {
        $query = GateLog::with(['visitor.flat', 'guardUser'])->latest();

        if ($search = $request->input('search')) {
            $query->whereHas('visitor', function ($q) use ($search) {
                $q->where('visitor_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('gate_pass_code', 'like', "%{$search}%");
            });
        }

        $logs = $query->paginate(20);

        return view('guard.gate-logs', compact('logs'));
    }
}
