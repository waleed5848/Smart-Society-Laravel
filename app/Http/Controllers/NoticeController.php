<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
  
    public function index()
    {
        $notices = Notice::with('creator')->latest()->get();
        return view('admin.notices.index', compact('notices'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'required|string',
            'category'  => 'required|string|max:100',
            'is_urgent' => 'nullable|boolean',
        ]);

        Notice::create([
            'title'      => $request->title,
            'content'    => $request->content,
            'category'   => $request->category,
            'is_urgent'  => $request->has('is_urgent') ? (bool)$request->is_urgent : false,
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Notice published successfully!');
    }

    
    public function destroy($id)
    {
        $notice = Notice::findOrFail($id);
        $notice->delete();

        return back()->with('success', 'Notice deleted successfully!');
    }
}
