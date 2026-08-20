<?php

namespace App\Http\Controllers;

use App\Models\SocietyGuideline;
use Illuminate\Http\Request;

class SocietyGuidelineController extends Controller
{
    
    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'content'  => 'required|string',
        ]);

        SocietyGuideline::create($request->only(['title', 'category', 'content']));

        return back()->with('success', 'Society Guideline published successfully.');
    }

    
    public function destroy($id)
    {
        $guideline = SocietyGuideline::findOrFail($id);
        $guideline->delete();

        return back()->with('success', 'Society Guideline removed.');
    }
}
