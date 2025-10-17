<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeavePassController extends Controller
{
    public function index()
    {
        return view('user.leavePass');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'exit_date' => 'required|date',
            'entry_date' => 'required|date|after:exit_date',
            'place' => 'required|string|max:255',
            'reason' => 'required|string|min:10',
            'permission' => 'required|in:Coordinator,HOD',
        ]);

        // Redirect to dashboard after successful submission
        return redirect()->route('dashboard')->with('success', 'Leave pass request submitted successfully!');
    }
}
