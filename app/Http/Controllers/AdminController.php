<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\GatePass;
use App\Models\LeavePass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if (!$user || !$user->isAdmin()) {
            abort(403);
        }

        // Get statistics
        $totalStudents = User::where('role', 'user')->count();
        $totalGatePasses = GatePass::count();
        $totalLeavePasses = LeavePass::count();
        
        // Pending approvals
        $pendingGatePasses = GatePass::where('status', 'pending')->count();
        $pendingLeavePasses = LeavePass::where('status', 'pending')->count();
        
        // Recent pass applications (last 10)
        $recentGatePasses = GatePass::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        $recentLeavePasses = LeavePass::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        // Today's statistics
        $todayGatePasses = GatePass::whereDate('created_at', today())->count();
        $todayLeavePasses = LeavePass::whereDate('created_at', today())->count();
        
        // Active passes (approved and within date range)
        $activeGatePasses = GatePass::where('status', 'approved')
            ->whereDate('from_datetime', '<=', today())
            ->whereDate('to_datetime', '>=', today())
            ->count();
            
        $activeLeavePasses = LeavePass::where('status', 'approved')
            ->whereDate('from_date', '<=', today())
            ->whereDate('to_date', '>=', today())
            ->count();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalGatePasses', 
            'totalLeavePasses',
            'pendingGatePasses',
            'pendingLeavePasses',
            'recentGatePasses',
            'recentLeavePasses',
            'todayGatePasses',
            'todayLeavePasses',
            'activeGatePasses',
            'activeLeavePasses'
        ));
    }
    
    public function approveGatePass(Request $request, $id)
    {
        $user = $request->user();
        if (!$user || !$user->isAdmin()) {
            abort(403);
        }
        
        $gatePass = GatePass::findOrFail($id);
        $gatePass->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now()
        ]);
        
        return redirect()->back()->with('success', 'Gate pass approved successfully.');
    }
    
    public function rejectGatePass(Request $request, $id)
    {
        $user = $request->user();
        if (!$user || !$user->isAdmin()) {
            abort(403);
        }
        
        $gatePass = GatePass::findOrFail($id);
        $gatePass->update([
            'status' => 'rejected',
            'approved_by' => $user->id,
            'approved_at' => now()
        ]);
        
        return redirect()->back()->with('success', 'Gate pass rejected.');
    }
    
    public function approveLeavePass(Request $request, $id)
    {
        $user = $request->user();
        if (!$user || !$user->isAdmin()) {
            abort(403);
        }
        
        $leavePass = LeavePass::findOrFail($id);
        $leavePass->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now()
        ]);
        
        return redirect()->back()->with('success', 'Leave pass approved successfully.');
    }
    
    public function rejectLeavePass(Request $request, $id)
    {
        $user = $request->user();
        if (!$user || !$user->isAdmin()) {
            abort(403);
        }
        
        $leavePass = LeavePass::findOrFail($id);
        $leavePass->update([
            'status' => 'rejected',
            'approved_by' => $user->id,
            'approved_at' => now()
        ]);
        
        return redirect()->back()->with('success', 'Leave pass rejected.');
    }
}
