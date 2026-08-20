<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Flat;
use Illuminate\Http\Request;

class FlatController extends Controller
{
    public function index()
    {
        $flats = Flat::all();
        return view('flats.index', compact('flats'));
    }

    public function create()
    {
        return view('flats.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'block_name' => 'required|string|max:255',
            'flat_number' => 'required|string|max:255',
            'occupancy_type' => 'nullable|string|max:255',
            'status' => 'required|string|max:255',
        ]);

        Flat::create($request->all());

        return redirect()->route('admin.flats.index')->with('success', 'Flat successfully added!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $flat = Flat::findOrFail($id);
        return view('flats.edit', compact('flat'));
    }

    public function update(Request $request, string $id)
    {
        $flat = Flat::findOrFail($id);

        $request->validate([
            'block_name' => 'required|string|max:255',
            'flat_number' => 'required|string|max:255',
            'occupancy_type' => 'nullable|string|max:255',
            'status' => 'required|string|max:255',
        ]);

        $flat->update($request->all());

        return redirect()->route('admin.flats.index')->with('success', 'Flat successfully updated!');
    }

    public function destroy(string $id)
    {
        $flat = Flat::findOrFail($id);
        $flat->delete();

        return redirect()->route('admin.flats.index')->with('success', 'Flat successfully removed!');
    }
}