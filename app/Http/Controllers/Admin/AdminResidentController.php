<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminResidentController extends Controller
{
    
    public function index()
    {
        $residents = \App\Models\User::all(); 
        return view('resident.index', compact('residents'));
    }

   
    public function create()
    {
        return view('resident.create');
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'resident',
        ]);

        return redirect()->route('admin.residents.index')->with('success', 'Resident successfully added!');
    }

   
    public function show(string $id)
    {
        //
    }

    
    public function edit(string $id)
    {
        $resident = \App\Models\User::findOrFail($id);
        return view('resident.edit', compact('resident'));
    }

    public function update(Request $request, string $id)
    {
        $resident = \App\Models\User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $resident->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $resident->update([
                'password' => bcrypt($request->password),
            ]);
        }

        return redirect()->route('admin.residents.index')->with('success', 'Resident successfully updated!');
    }

    public function destroy(string $id)
    {
        $resident = \App\Models\User::findOrFail($id);
        $resident->delete();

        return redirect()->route('admin.residents.index')->with('success', 'Resident successfully removed!');
    }
}