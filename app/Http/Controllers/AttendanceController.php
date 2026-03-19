<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Handle Clock In (GREEN Button)
     */
    public function clockIn(Request $request)
    {
        // 1. Security Check: Only 'employee' can clock in
        if (Auth::user()->role !== 'employee') {
            return back()->with('error', 'Unauthorized access.');
        }

        $userId = Auth::id();
        $now = Carbon::now();
        $today = $now->toDateString();
        $currentTime = $now->toTimeString();

        // --- NEW AUTO-CLEANUP LOGIC START ---
        
        // Find ANY attendance record in the system that hasn't clocked out yet
        $openSessions = Attendance::whereNull('time_out')->get();

      foreach ($openSessions as $session) {
    $startTime = Carbon::parse($session->time_in);
    $hoursElapsed = $startTime->diffInHours($now);

    if ($session->user_id !== $userId || $hoursElapsed >= 12) {
        $session->update([
            // FIX: Use $now to record the actual time they were auto-clocked out
            'time_out' => $now->toTimeString(), 
            'note'     => 'System Auto-Clock Out (Forgot to clock out)' 
        ]);
    }
}
        
        // --- NEW AUTO-CLEANUP LOGIC END ---

        // 2. Prevent Forgery: Check if already clocked in today
        $attendance = Attendance::where('user_id', $userId)
                                ->where('date', $today)
                                ->first();

        if ($attendance) {
            return back()->with('error', 'You have already clocked in today!');
        }

        // 3. Store Data
        Attendance::create([
            'user_id' => $userId,
            'date' => $today,
            'time_in' => $currentTime,
        ]);

        return back()->with('success', 'Clock In successful at ' . $currentTime);
    }

    /**
     * Handle Clock Out (PURPLE Button)
     */
    public function clockOut(Request $request)
    {
        if (Auth::user()->role !== 'employee') {
            return back()->with('error', 'Unauthorized access.');
        }

        $userId = Auth::id();
        $today = Carbon::today()->toDateString();

        $attendance = Attendance::where('user_id', $userId)
                                ->where('date', $today)
                                ->whereNull('time_out')
                                ->first();

        if (!$attendance) {
            return back()->with('error', 'Error: You must Clock In first or you already Clocked Out!');
        }

        $attendance->update([
            'time_out' => Carbon::now()->toTimeString(),
        ]);

        return back()->with('success', 'Clock Out successful at ' . Carbon::now()->toTimeString());
    }

    public function index()
    {
        return view('attendance');
    }
}