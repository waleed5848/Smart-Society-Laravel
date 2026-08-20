<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class MaintenanceStaffController extends Controller
{
   
    public function dashboard()
    {
        $staffId = auth()->id();

        // Assigned complaints for logged-in staff member
        $assignedComplaints = Complaint::with('assignedStaff')
            ->where('assigned_to', $staffId)
            ->latest()
            ->get();

        $stats = [
            'totalAssigned' => $assignedComplaints->count(),
            'pending'       => $assignedComplaints->where('status', 'Pending')->count() + $assignedComplaints->where('status', 'Assigned')->count(),
            'inProgress'    => $assignedComplaints->where('status', 'In Progress')->count(),
            'resolved'      => $assignedComplaints->where('status', 'Resolved')->count(),
        ];

        return view('staff.staff-dashboard', compact('assignedComplaints', 'stats'));
    }

    
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status'      => 'required|in:Assigned,In Progress,Resolved',
            'staff_notes' => 'nullable|string|max:1000',
        ]);

        $complaint = Complaint::where('id', $id)
            ->where(function ($query) {
                $query->where('assigned_to', auth()->id())
                      ->orWhereRaw('? = ?', [auth()->user()->role ?? '', 'admin']);
            })
            ->firstOrFail();

        $complaint->update([
            'status'      => $request->status,
            'staff_notes' => $request->staff_notes ?: $complaint->staff_notes,
        ]);

        return back()->with('success', "Complaint #{$complaint->id} status updated to {$request->status}.");
    }
}
