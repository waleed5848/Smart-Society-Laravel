<?php

namespace App\Http\Controllers;

use App\Models\EmergencyContact;
use Illuminate\Http\Request;

class EmergencyContactController extends Controller
{
    
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'phone'       => 'required|string|max:50',
            'category'    => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
        ]);

        EmergencyContact::create($request->only(['name', 'phone', 'category', 'description']));

        return back()->with('success', 'Emergency Contact added successfully.');
    }

    
    public function destroy($id)
    {
        $contact = EmergencyContact::findOrFail($id);
        $contact->delete();

        return back()->with('success', 'Emergency Contact removed.');
    }
}
