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
            'exit_time' => 'required|date|after:now',
            'entry_time' => 'required|date|after:exit_time',
            'reason' => 'required|string|min:10',
        ]);

        $exitTime = new \DateTime($validated['exit_time']);
        $entryTime = new \DateTime($validated['entry_time']);
        
        // Calculate duration in hours
        $duration = $exitTime->diff($entryTime);
        $durationHours = ($duration->days * 24) + $duration->h + ($duration->i / 60);
        
        // Determine if it's a weekend (Saturday or Sunday)
        $dayOfWeek = (int)$exitTime->format('N'); // 1=Monday, 7=Sunday
        $isWeekend = in_array($dayOfWeek, [6, 7]); // 6=Saturday, 7=Sunday
        
        // Determine pass type based on day and duration
        // Weekend ≤4 hours: standard (warden only)
        // Weekend >4 hours OR Weekday: special (guardian + warden)
        if ($isWeekend && $durationHours <= 4) {
            $passType = 'standard'; // Warden approval only
        } else {
            $passType = 'special'; // Guardian + Warden approval required
        }
        
        // Check for overlapping passes (no stacking allowed)
        $overlappingPasses = GatePass::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->where(function($query) use ($exitTime, $entryTime) {
                $query->whereBetween('from_datetime', [$exitTime, $entryTime])
                      ->orWhereBetween('to_datetime', [$exitTime, $entryTime])
                      ->orWhere(function($q) use ($exitTime, $entryTime) {
                          $q->where('from_datetime', '<=', $exitTime)
                            ->where('to_datetime', '>=', $entryTime);
                      });
            })
            ->exists();
            
        if ($overlappingPasses) {
            return redirect()->back()->withErrors([
                'exit_time' => 'You cannot have overlapping gate passes. Please choose different times that do not conflict with your existing passes.'
            ])->withInput();
        }
        
        GatePass::create([
            'user_id' => $user->id,
            'purpose' => $validated['place'] . ' - ' . $validated['reason'],
            'from_datetime' => $validated['exit_time'],
            'to_datetime' => $validated['entry_time'],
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
