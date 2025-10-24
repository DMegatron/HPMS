<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GatePass;
use App\Models\LeavePass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PassScannerController extends Controller
{
    /**
     * Verify a pass by QR code data (JSON)
     * POST /api/pass/verify
     */
    public function verifyPass(Request $request)
    {
        // Check if user is admin
        if (!$request->user() || !$request->user()->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'qr_data' => 'required|string',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'QR data is required',
                'errors' => $validator->errors()
            ], 422);
        }
        
        // Decode QR JSON data
        $qrData = json_decode($request->qr_data, true);
        
        if (!$qrData || !isset($qrData['type']) || !isset($qrData['id'])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid QR code format'
            ], 400);
        }
        
        // Find pass based on type and ID
        if ($qrData['type'] === 'gate_pass') {
            $pass = GatePass::find($qrData['id']);
            if ($pass) {
                return $this->formatPassResponse($pass, 'gate');
            }
        } elseif ($qrData['type'] === 'leave_pass') {
            $pass = LeavePass::find($qrData['id']);
            if ($pass) {
                return $this->formatPassResponse($pass, 'leave');
            }
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Pass not found'
        ], 404);
    }
    
    /**
     * Scan gate pass (handles both exit and entry based on state)
     * POST /api/scan/gatepass
     */
    public function scanGatePass(Request $request)
    {
        // Check if user is admin
        if (!$request->user() || !$request->user()->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'qr_data' => 'required|string',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        
        // Decode QR JSON data
        $qrData = json_decode($request->qr_data, true);
        
        if (!$qrData || !isset($qrData['type']) || !isset($qrData['id']) || $qrData['type'] !== 'gate_pass') {
            return response()->json([
                'success' => false,
                'message' => 'Invalid gate pass QR code'
            ], 400);
        }
        
        $gatePass = GatePass::find($qrData['id']);
        
        if (!$gatePass) {
            return response()->json([
                'success' => false,
                'message' => 'Gate pass not found'
            ], 404);
        }
        
        // Check if pass is approved
        if ($gatePass->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Gate pass is not approved',
                'status' => $gatePass->status
            ], 403);
        }
        
        // Check if pass is expired
        if ($gatePass->is_expired) {
            return response()->json([
                'success' => false,
                'message' => 'Gate pass has expired'
            ], 403);
        }
        
        $now = now();
        
        // If already exited, record entry
        if ($gatePass->actual_exit_time) {
            // Check if already entered
            if ($gatePass->actual_entry_time) {
                return response()->json([
                    'success' => false,
                    'message' => 'Student has already entered back',
                    'exit_time' => $gatePass->actual_exit_time->format('Y-m-d H:i:s'),
                    'entry_time' => $gatePass->actual_entry_time->format('Y-m-d H:i:s')
                ], 400);
            }
            
            // Record entry time
            $gatePass->actual_entry_time = $now;
            
            // Check if overdue
            if ($now->greaterThan($gatePass->to_datetime)) {
                $gatePass->is_overdue = true;
            }
            
            $gatePass->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Entry recorded successfully',
                'action' => 'entry',
                'data' => [
                    'pass_id' => $gatePass->id,
                    'pass_type' => 'gate',
                    'student_name' => $gatePass->user->name,
                    'student_id' => $gatePass->user->student_id,
                    'hostel_name' => $gatePass->user->hostel_name,
                    'hostel_room' => $gatePass->user->hostel_room_no,
                    'purpose' => $gatePass->purpose,
                    'from_datetime' => $gatePass->from_datetime->format('Y-m-d H:i:s'),
                    'to_datetime' => $gatePass->to_datetime->format('Y-m-d H:i:s'),
                    'exit_time' => $gatePass->actual_exit_time->format('Y-m-d H:i:s'),
                    'entry_time' => $gatePass->actual_entry_time->format('Y-m-d H:i:s'),
                    'is_overdue' => $gatePass->is_overdue,
                    'scanned_at' => $now->format('Y-m-d H:i:s')
                ]
            ], 200);
        }
        
        // Check if current time is before from_datetime
        if ($now->lessThan($gatePass->from_datetime)) {
            return response()->json([
                'success' => false,
                'message' => 'Not allowed yet. Gate pass is valid from ' . $gatePass->from_datetime->format('M d, Y H:i'),
                'from_datetime' => $gatePass->from_datetime->format('Y-m-d H:i:s'),
                'current_time' => $now->format('Y-m-d H:i:s')
            ], 403);
        }
        
        // Record exit time
        $gatePass->actual_exit_time = $now;
        $gatePass->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Exit recorded successfully',
            'action' => 'exit',
            'data' => [
                'pass_id' => $gatePass->id,
                'pass_type' => 'gate',
                'student_name' => $gatePass->user->name,
                'student_id' => $gatePass->user->student_id,
                'hostel_name' => $gatePass->user->hostel_name,
                'hostel_room' => $gatePass->user->hostel_room_no,
                'purpose' => $gatePass->purpose,
                'from_datetime' => $gatePass->from_datetime->format('Y-m-d H:i:s'),
                'to_datetime' => $gatePass->to_datetime->format('Y-m-d H:i:s'),
                'exit_time' => $gatePass->actual_exit_time->format('Y-m-d H:i:s'),
                'scanned_at' => $now->format('Y-m-d H:i:s')
            ]
        ], 200);
    }
    
    /**
     * Scan gate pass for exit
     * POST /api/scan/gatepass/exit
     */
    public function scanGatePassExit(Request $request)
    {
        return $this->scanGatePass($request);
    }
    
    /**
     * Scan gate pass for entry
     * POST /api/scan/gatepass/entry
     */
    public function scanGatePassEntry(Request $request)
    {
        return $this->scanGatePass($request);
    }
    
    /**
     * Scan leave pass (handles both exit and entry based on state)
     * POST /api/scan/leavepass
     */
    public function scanLeavePass(Request $request)
    {
        // Check if user is admin
        if (!$request->user() || !$request->user()->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'qr_data' => 'required|string',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        
        // Decode QR JSON data
        $qrData = json_decode($request->qr_data, true);
        
        if (!$qrData || !isset($qrData['type']) || !isset($qrData['id']) || $qrData['type'] !== 'leave_pass') {
            return response()->json([
                'success' => false,
                'message' => 'Invalid leave pass QR code'
            ], 400);
        }
        
        $leavePass = LeavePass::find($qrData['id']);
        
        if (!$leavePass) {
            return response()->json([
                'success' => false,
                'message' => 'Leave pass not found'
            ], 404);
        }
        
        // Check if pass is approved
        if ($leavePass->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Leave pass is not approved',
                'status' => $leavePass->status
            ], 403);
        }
        
        // Check if pass is expired
        if ($leavePass->is_expired) {
            return response()->json([
                'success' => false,
                'message' => 'Leave pass has expired'
            ], 403);
        }
        
        $now = now();
        $today = $now->toDateString();
        
        // If already exited, record entry
        if ($leavePass->actual_exit_time) {
            // Check if already entered
            if ($leavePass->actual_entry_time) {
                return response()->json([
                    'success' => false,
                    'message' => 'Student has already entered back',
                    'exit_time' => $leavePass->actual_exit_time->format('Y-m-d H:i:s'),
                    'entry_time' => $leavePass->actual_entry_time->format('Y-m-d H:i:s')
                ], 400);
            }
            
            // Record entry time
            $leavePass->actual_entry_time = $now;
            
            // Check if overdue
            if ($now->greaterThan($leavePass->to_date->endOfDay())) {
                $leavePass->is_overdue = true;
            }
            
            $leavePass->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Entry recorded successfully',
                'action' => 'entry',
                'data' => [
                    'pass_id' => $leavePass->id,
                    'pass_type' => 'leave',
                    'student_name' => $leavePass->user->name,
                    'student_id' => $leavePass->user->student_id,
                    'hostel_name' => $leavePass->user->hostel_name,
                    'hostel_room' => $leavePass->user->hostel_room_no,
                    'purpose' => $leavePass->purpose,
                    'destination' => $leavePass->destination,
                    'from_date' => $leavePass->from_date->format('Y-m-d'),
                    'to_date' => $leavePass->to_date->format('Y-m-d'),
                    'exit_time' => $leavePass->actual_exit_time->format('Y-m-d H:i:s'),
                    'entry_time' => $leavePass->actual_entry_time->format('Y-m-d H:i:s'),
                    'is_overdue' => $leavePass->is_overdue,
                    'scanned_at' => $now->format('Y-m-d H:i:s')
                ]
            ], 200);
        }
        
        // Check if current date is before from_date
        if ($today < $leavePass->from_date->toDateString()) {
            return response()->json([
                'success' => false,
                'message' => 'Not allowed yet. Leave pass is valid from ' . $leavePass->from_date->format('M d, Y'),
                'from_date' => $leavePass->from_date->format('Y-m-d'),
                'current_date' => $today
            ], 403);
        }
        
        // Record exit time
        $leavePass->actual_exit_time = $now;
        $leavePass->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Exit recorded successfully',
            'action' => 'exit',
            'data' => [
                'pass_id' => $leavePass->id,
                'pass_type' => 'leave',
                'student_name' => $leavePass->user->name,
                'student_id' => $leavePass->user->student_id,
                'hostel_name' => $leavePass->user->hostel_name,
                'hostel_room' => $leavePass->user->hostel_room_no,
                'purpose' => $leavePass->purpose,
                'destination' => $leavePass->destination,
                'from_date' => $leavePass->from_date->format('Y-m-d'),
                'to_date' => $leavePass->to_date->format('Y-m-d'),
                'exit_time' => $leavePass->actual_exit_time->format('Y-m-d H:i:s'),
                'scanned_at' => $now->format('Y-m-d H:i:s')
            ]
        ], 200);
    }
    
    /**
     * Scan leave pass for exit
     * POST /api/scan/leavepass/exit
     */
    public function scanLeavePassExit(Request $request)
    {
        return $this->scanLeavePass($request);
    }
    
    /**
     * Scan leave pass for entry
     * POST /api/scan/leavepass/entry
     */
    public function scanLeavePassEntry(Request $request)
    {
        return $this->scanLeavePass($request);
    }
    
    /**
     * Format pass response for verification
     */
    private function formatPassResponse($pass, $type)
    {
        $isValid = $pass->status === 'approved' && !$pass->is_expired;
        
        $data = [
            'pass_id' => $pass->id,
            'pass_type' => $type,
            'qr_code' => $pass->qr_code,
            'status' => $pass->status,
            'is_expired' => $pass->is_expired,
            'is_valid' => $isValid,
            'student' => [
                'name' => $pass->user->name,
                'student_id' => $pass->user->student_id,
                'email' => $pass->user->email,
                'year' => $pass->user->year,
                'course' => $pass->user->course,
                'department' => $pass->user->department,
                'hostel_name' => $pass->user->hostel_name,
                'hostel_room' => $pass->user->hostel_room_no,
            ],
            'purpose' => $pass->purpose,
            'actual_exit_time' => $pass->actual_exit_time ? $pass->actual_exit_time->format('Y-m-d H:i:s') : null,
            'actual_entry_time' => $pass->actual_entry_time ? $pass->actual_entry_time->format('Y-m-d H:i:s') : null,
            'is_overdue' => $pass->is_overdue ?? false,
        ];
        
        if ($type === 'gate') {
            $data['from_datetime'] = $pass->from_datetime->format('Y-m-d H:i:s');
            $data['to_datetime'] = $pass->to_datetime->format('Y-m-d H:i:s');
            $data['pass_type_label'] = ucfirst($pass->pass_type);
        } else {
            $data['from_date'] = $pass->from_date->format('Y-m-d');
            $data['to_date'] = $pass->to_date->format('Y-m-d');
            $data['destination'] = $pass->destination;
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Pass found',
            'data' => $data
        ], 200);
    }
}
