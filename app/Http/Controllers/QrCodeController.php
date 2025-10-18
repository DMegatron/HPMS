<?php

namespace App\Http\Controllers;

use App\Models\GatePass;
use App\Models\LeavePass;
use Illuminate\Http\Request;

class QrCodeController extends Controller
{
    /**
     * Display QR code for gate pass
     */
    public function showGatePass($id)
    {
        $gatePass = GatePass::with('user')->findOrFail($id);
        
        // Check if user owns this pass or is admin
        if (auth()->id() !== $gatePass->user_id && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        // Check if pass is approved
        if ($gatePass->status !== 'approved') {
            abort(403, 'Pass must be approved to view QR code');
        }
        
        return view('qr.gate-pass', compact('gatePass'));
    }

    /**
     * Display QR code for leave pass
     */
    public function showLeavePass($id)
    {
        $leavePass = LeavePass::with('user')->findOrFail($id);
        
        // Check if user owns this pass or is admin
        if (auth()->id() !== $leavePass->user_id && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        // Check if pass is approved
        if ($leavePass->status !== 'approved') {
            abort(403, 'Pass must be approved to view QR code');
        }
        
        return view('qr.leave-pass', compact('leavePass'));
    }

    /**
     * Download QR code as SVG for gate pass
     */
    public function downloadGatePass($id)
    {
        $gatePass = GatePass::with('user')->findOrFail($id);
        
        // Check if user owns this pass
        if (auth()->id() !== $gatePass->user_id && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        if ($gatePass->status !== 'approved') {
            abort(403, 'Pass must be approved to download QR code');
        }
        
        $svg = $gatePass->getQrCodeSvg();
        $filename = 'gate-pass-' . $gatePass->id . '-' . $gatePass->user->student_id . '.svg';
        
        return response($svg)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Download QR code as SVG for leave pass
     */
    public function downloadLeavePass($id)
    {
        $leavePass = LeavePass::with('user')->findOrFail($id);
        
        // Check if user owns this pass
        if (auth()->id() !== $leavePass->user_id && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        if ($leavePass->status !== 'approved') {
            abort(403, 'Pass must be approved to download QR code');
        }
        
        $svg = $leavePass->getQrCodeSvg();
        $filename = 'leave-pass-' . $leavePass->id . '-' . $leavePass->user->student_id . '.svg';
        
        return response($svg)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
