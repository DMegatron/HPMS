<?php

namespace App\Http\Controllers;

use App\Models\GatePass;
use Illuminate\Http\Request;

class GatePassController extends Controller
{
    /**
     * Display the gate pass page for users.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Check for overlapping gate passes
        $overlappingPasses = GatePass::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->where('to_datetime', '>=', now())
            ->get();
            
        // If user has overlapping passes, redirect back with message
        if ($overlappingPasses->count() > 0) {
            $currentPass = $overlappingPasses->first();
            return redirect()->route('dashboard')->with('error', 
                'You cannot apply for overlapping gate passes. Please complete your current pass (ending ' . 
                $currentPass->to_datetime->format('M d, h:i A') . ') before applying for another.'
            );
        }
        
        // Check if this would require guardian approval
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();
        
        $weeklyGatePasses = GatePass::where('user_id', $user->id)
            ->whereBetween('from_datetime', [$startOfWeek, $endOfWeek])
            ->whereIn('status', ['pending', 'approved'])
            ->count();
            
        $requiresGuardianApproval = $weeklyGatePasses > 0;
        
        return view('user.gatePass', compact('requiresGuardianApproval'));
    }

    /**
     * Store a new gate pass request.
     */
    public function store(Request $request)
    {
        $user = $request->user();
        
        $validated = $request->validate([
            'place' => 'required|string|max:255',
            'pass_date' => 'required|date|after_or_equal:today|before_or_equal:tomorrow',
            'exit_time' => 'required|date_format:H:i',
            'entry_time' => 'required|date_format:H:i|after:exit_time',
            'reason' => 'required|string|min:10',
        ]);

        // Combine date and time into datetime strings
        $exitDateTime = $validated['pass_date'] . ' ' . $validated['exit_time'];
        $entryDateTime = $validated['pass_date'] . ' ' . $validated['entry_time'];
        
        $exitTime = new \DateTime($exitDateTime);
        $entryTime = new \DateTime($entryDateTime);
        
        // Validate that exit time is not in the past if pass_date is today
        if ($validated['pass_date'] === now()->toDateString() && $exitTime < now()) {
            return redirect()->back()->withErrors([
                'exit_time' => 'Exit time cannot be in the past.'
            ])->withInput();
        }
        
        // Validate that entry time is after exit time (on same day)
        if ($entryTime <= $exitTime) {
            return redirect()->back()->withErrors([
                'entry_time' => 'Return time must be after exit time.'
            ])->withInput();
        }
        
        // Calculate duration in hours
        $interval = $exitTime->diff($entryTime);
        $durationHours = $interval->h + ($interval->i / 60);
        
        // Determine if it's a weekend (Saturday or Sunday)
        $dayOfWeek = (int)$exitTime->format('N'); // 1=Monday, 7=Sunday
        $isWeekend = in_array($dayOfWeek, [6, 7]); // 6=Saturday, 7=Sunday
        
        // Determine pass type based on day and duration
        // Weekday (any duration): special (guardian + warden)
        // Weekend <=4 hours: standard (warden only)
        // Weekend >4 hours: special (guardian + warden)
        if ($isWeekend && $durationHours <= 4) {
            $passType = 'standard'; // Warden approval only
        } else {
            $passType = 'special'; // Guardian + Warden approval required
        }
        
        // Check for overlapping passes (no stacking allowed)
        $overlappingPasses = GatePass::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->where(function($query) use ($exitDateTime, $entryDateTime) {
                $query->whereBetween('from_datetime', [$exitDateTime, $entryDateTime])
                      ->orWhereBetween('to_datetime', [$exitDateTime, $entryDateTime])
                      ->orWhere(function($q) use ($exitDateTime, $entryDateTime) {
                          $q->where('from_datetime', '<=', $exitDateTime)
                            ->where('to_datetime', '>=', $entryDateTime);
                      });
            })
            ->exists();
            
        if ($overlappingPasses) {
            return redirect()->back()->withErrors([
                'pass_date' => 'You cannot have overlapping gate passes. Please choose different times that do not conflict with your existing passes.'
            ])->withInput();
        }
        
        GatePass::create([
            'user_id' => $user->id,
            'purpose' => $validated['place'] . ' - ' . $validated['reason'],
            'from_datetime' => $exitDateTime,
            'to_datetime' => $entryDateTime,
            'pass_type' => $passType,
            'status' => 'pending',
            'guardian_contact' => $user->guardian_contact_no,
            'guardian_approved' => false,
            'warden_approved' => false,
        ]);

        $message = 'Gate pass request submitted successfully! ';
        if ($passType === 'special') {
            $message .= 'Guardian and warden approval required.';
        } else {
            $message .= 'Awaiting warden approval.';
        }

        return redirect()->route('dashboard')->with('success', $message);
    }
}
