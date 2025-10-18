<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeavePassController extends Controller
{
    public function index()
    {
        // Check for any pending leave pass
        $hasPendingLeavePass = \App\Models\LeavePass::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->exists();

        if ($hasPendingLeavePass) {
            return redirect()->route('dashboard')
                ->with('error', 'You already have a pending leave pass request. Please wait for it to be approved or rejected before applying for another.');
        }

        // Check for any active (approved) leave pass
        $hasActiveLeavePass = \App\Models\LeavePass::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->where('to_date', '>=', now()->toDateString())
            ->exists();

        if ($hasActiveLeavePass) {
            return redirect()->route('dashboard')
                ->with('error', 'You already have an active leave pass. You cannot apply for another leave pass while one is active.');
        }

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

        // Check for any pending leave pass
        $hasPendingLeavePass = \App\Models\LeavePass::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->exists();

        if ($hasPendingLeavePass) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['exit_date' => 'You already have a pending leave pass request. Please wait for it to be approved or rejected before applying for another.']);
        }

        // Check for any active (approved) leave pass
        $hasActiveLeavePass = \App\Models\LeavePass::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->where('to_date', '>=', now()->toDateString())
            ->exists();

        if ($hasActiveLeavePass) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['exit_date' => 'You already have an active leave pass. You cannot apply for another leave pass while one is active.']);
        }

        // Create leave pass
        \App\Models\LeavePass::create([
            'user_id' => Auth::id(),
            'purpose' => $validated['reason'],
            'from_date' => $validated['exit_date'],
            'to_date' => $validated['entry_date'],
            'destination' => $validated['place'],
            'guardian_contact' => Auth::user()->guardian_contact_no ?? 'Not provided',
            'coordinator_name' => $validated['permission'],
            'status' => 'pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Leave pass request submitted successfully!');
    }
}
