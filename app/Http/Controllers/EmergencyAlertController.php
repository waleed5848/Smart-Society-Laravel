<?php

namespace App\Http\Controllers;

use App\Models\EmergencyAlert;
use Illuminate\Http\Request;

class EmergencyAlertController extends Controller
{
    
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'message' => 'required|string',
        ]);

       
        EmergencyAlert::query()->update(['is_active' => false]);

        EmergencyAlert::create([
            'title'      => $request->title,
            'message'    => $request->message,
            'is_active'  => true,
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Emergency Alert broadcasted live to all dashboards!');
    }

   
    public function toggle($id)
    {
        $alert = EmergencyAlert::findOrFail($id);
        $newStatus = !$alert->is_active;

        if ($newStatus) {
            EmergencyAlert::where('id', '!=', $alert->id)->update(['is_active' => false]);
        }

        $alert->update(['is_active' => $newStatus]);

        $statusText = $newStatus ? 'activated' : 'deactivated';
        return back()->with('success', "Emergency alert has been {$statusText} successfully.");
    }

    
    public function destroy($id)
    {
        $alert = EmergencyAlert::findOrFail($id);
        $alert->delete();

        return back()->with('success', 'Emergency alert deleted.');
    }

   
    public function activeAlert()
    {
        $alert = EmergencyAlert::where('is_active', true)->latest()->first();

        return response()->json([
            'active' => (bool)$alert,
            'alert'  => $alert ? [
                'id'         => $alert->id,
                'title'      => $alert->title,
                'message'    => $alert->message,
                'created_at' => optional($alert->created_at)->format('d M Y, h:i A'),
            ] : null,
        ]);
    }
}
