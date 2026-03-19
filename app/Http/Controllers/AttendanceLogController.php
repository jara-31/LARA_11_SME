<?php

namespace App\Http\Controllers;

use App\Models\Attendance; // This connects to your database table
use Illuminate\Http\Request;

class AttendanceLogController extends Controller
{
    public function index()
    {
        // Fetches all records and the names of the employees
        $logs = Attendance::with('user')->orderBy('date', 'desc')->get();
        
        return view('admin.attendance-logs', compact('logs'));
    }
}