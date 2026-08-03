<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceLogController extends Controller
{
    public function index()
    {
        // Fetches only attendance records from the same branch as the logged-in admin
        $logs = Attendance::whereHas('user', function($q) {
                    $q->where('branch_id', auth()->user()->branch_id);
                })
                ->with('user')
                ->orderBy('date', 'desc')
                ->get();
        
        return view('admin.attendance-logs', compact('logs'));
    }
}