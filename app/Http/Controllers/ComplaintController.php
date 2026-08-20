<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    
    public function index()
    {
        $complaints = Complaint::with('assignedStaff')->latest()->get();
        $staffUsers = User::whereIn('role', ['staff', 'maintenance'])->get();
        return view('complaints.index', compact('complaints', 'staffUsers'));
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'flat_no'        => 'required|string',
            'category'       => 'required|string',
            'complaint_text' => 'required|string',
            'photo'          => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/complaints'), $filename);
            $photoPath = 'uploads/complaints/' . $filename;
        }

        Complaint::create([
            'flat_no'        => $request->flat_no,
            'category'       => $request->category,
            'complaint_text' => $request->complaint_text,
            'photo'          => $photoPath,
            'status'         => 'Pending'
        ]);

        return redirect()->back()->with('success', 'Complaint submitted successfully!');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Assigned,In Progress,Resolved'
        ]);

        $complaint = Complaint::findOrFail($id);
        $complaint->status = $request->status;
        $complaint->save();

        return redirect()->back()->with('success', 'Complaint status updated successfully!');
    }

   
    public function assignStaff(Request $request, $id)
    {
        $request->validate([
            'staff_id' => 'required|exists:users,id',
        ]);

        $complaint = Complaint::findOrFail($id);
        $complaint->update([
            'assigned_to' => $request->staff_id,
            'status'      => 'Assigned',
        ]);

        return redirect()->back()->with('success', 'Complaint assigned to maintenance staff successfully!');
    }

   
    public function destroy($id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->delete();

        return redirect()->back()->with('success', 'Complaint deleted successfully!');
    }
}
