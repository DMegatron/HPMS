<?php

namespace App\Http\Controllers;

use App\Models\GatePass;
use App\Models\LeavePass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Fetch all gate passes for the user
        $gatePasses = $user->gatePasses()
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Fetch all leave passes for the user
        $leavePasses = $user->leavePasses()
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('user.history', compact('gatePasses', 'leavePasses'));
    }
}
