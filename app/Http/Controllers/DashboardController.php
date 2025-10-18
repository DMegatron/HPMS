<?php

namespace App\Http\Controllers;

use App\Models\GatePass;
use App\Models\LeavePass;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the public welcome page.
     */
    public function welcome()
    {
        return view('welcome');
    }

    /**
     * Show the authenticated dashboard.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Check if user is admin and redirect to admin dashboard
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        
        // Get current week dates
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();
        
        // Get gate pass statistics
        $gatePasses = GatePass::where('user_id', $user->id)->get();
        $gatePassStats = [
            'total' => $gatePasses->count(),
            'pending' => $gatePasses->where('status', 'pending')->count(),
            'approved' => $gatePasses->where('status', 'approved')->count(),
            'rejected' => $gatePasses->where('status', 'rejected')->count(),
        ];
        
        // Get leave pass statistics
        $leavePasses = LeavePass::where('user_id', $user->id)->get();
        $leavePassStats = [
            'total' => $leavePasses->count(),
            'pending' => $leavePasses->where('status', 'pending')->count(),
            'approved' => $leavePasses->where('status', 'approved')->count(),
            'rejected' => $leavePasses->where('status', 'rejected')->count(),
        ];
        
        // Get active passes (approved and within current date range)
        $activeGatePasses = GatePass::where('user_id', $user->id)
            ->active()
            ->orderBy('from_datetime', 'asc')
            ->get();
            
        $activeLeavePasses = LeavePass::where('user_id', $user->id)
            ->active()
            ->orderBy('from_date', 'asc')
            ->get();
        
        // Check for overlapping gate passes (no stacking allowed)
        $overlappingPasses = GatePass::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->where('to_datetime', '>=', now())
            ->get();
        
        // Check for pending or active leave passes
        $hasPendingLeavePass = LeavePass::where('user_id', $user->id)
            ->where('status', 'pending')
            ->exists();
        
        $hasActiveLeavePass = LeavePass::where('user_id', $user->id)
            ->where('status', 'approved')
            ->where('to_date', '>=', now()->toDateString())
            ->first();
        
        $hasBlockingLeavePass = $hasPendingLeavePass || $hasActiveLeavePass;
            
        // Check if user has used their first free pass this week
        $weeklyGatePasses = GatePass::where('user_id', $user->id)
            ->whereBetween('from_datetime', [$startOfWeek, $endOfWeek])
            ->whereIn('status', ['pending', 'approved'])
            ->get();
            
        $canApplyGatePass = true;
        $requiresGuardianApproval = $weeklyGatePasses->count() > 0;
        $hasOverlappingPass = $overlappingPasses->count() > 0;
        
        // Get recent passes (last 5)
        $recentGatePasses = GatePass::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $recentLeavePasses = LeavePass::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('dashboard', compact(
            'gatePassStats', 
            'leavePassStats', 
            'recentGatePasses', 
            'recentLeavePasses',
            'activeGatePasses',
            'activeLeavePasses',
            'canApplyGatePass',
            'requiresGuardianApproval',
            'hasOverlappingPass',
            'overlappingPasses',
            'weeklyGatePasses',
            'startOfWeek',
            'endOfWeek',
            'hasBlockingLeavePass',
            'hasPendingLeavePass',
            'hasActiveLeavePass'
        ));
    }
}
