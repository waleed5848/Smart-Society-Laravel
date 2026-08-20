<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceBill;
use Illuminate\Http\Request;

class MaintenanceBillController extends Controller
{
    /**
    
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $bills = MaintenanceBill::all();
        return view('maintenance-bills.index', compact('bills'));
    }

    /**
     
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'flat_no' => 'required',
            'amount' => 'required|numeric',
        ]);

        MaintenanceBill::create($request->all());

        return redirect()->route('admin.maintenance-bills.index')->with('success', 'Maintenance bill added successfully!');
    }

    /**
    
     *
     * @param  \App\Models\MaintenanceBill  $maintenanceBill
     * @return \Illuminate\Http\Response
     */
    public function show(MaintenanceBill $maintenanceBill)
    {
        return redirect()->route('admin.maintenance-bills.index');
    }

    public function destroy(MaintenanceBill $maintenanceBill)
    {
        $maintenanceBill->delete();
        return redirect()->route('admin.maintenance-bills.index')->with('success', 'Maintenance bill deleted successfully!');
    }
}