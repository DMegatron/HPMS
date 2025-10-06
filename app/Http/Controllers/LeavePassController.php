<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeavePassController extends Controller
{
    /**
     * Display the leave pass page for users.
     */
    public function index(Request $request)
    {
        return view('user.leavePass');
    }
}
