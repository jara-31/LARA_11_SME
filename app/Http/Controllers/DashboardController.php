<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Sale; 
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. ADMIN LOGIC: Show Daily Sales History
        if ($user->role === 'admin') {
            // Fetch the last 10 daily sales records entered in the system
            $salesHistory = Sale::orderBy('created_at', 'asc')
                            ->where('created_at', '>=', Carbon::now()->subDays(10))
                            ->get();

            // Calculate Today's Revenue specifically from today's record
            $totalRevenue = Sale::whereDate('created_at', Carbon::today())->sum('total_sales');

            // Prepare data for the Bar Chart: Labels (Date) and Values (Amount)
            $chartData = $salesHistory->mapWithKeys(function($sale) {
                // Use the date (e.g., "02 Feb") as the label for the bar
                return [Carbon::parse($sale->created_at)->format('d M') => $sale->total_sales];
            });

            return view('admin.overview', compact('totalRevenue', 'chartData'));
        }

        // 2. EMPLOYEE LOGIC: Show Attendance & Earnings
        $attendances = Attendance::where('user_id', $user->id)
                        ->orderBy('date', 'desc')
                        ->get();

        $totalMonthlyEarnings = 0;
        foreach ($attendances as $attendance) {
            if ($attendance->time_in && $attendance->time_out && $user->hourly_wage > 0) {
                $in = Carbon::parse($attendance->time_in);
                $out = Carbon::parse($attendance->time_out);
                $totalHours = $in->diffInMinutes($out) / 60;
                $totalMonthlyEarnings += ($totalHours * $user->hourly_wage);
            }
        }

        $todayAttendance = $attendances->where('date', now()->toDateString())->first();

        return view('dashboard', compact('attendances', 'todayAttendance', 'totalMonthlyEarnings'));
    }
}