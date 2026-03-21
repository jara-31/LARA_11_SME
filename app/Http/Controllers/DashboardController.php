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
        
        // ↓ REPLACE your old $salesHistory with this ↓
        $salesHistory = Sale::whereHas('user', function($q) use ($user) {
                            $q->where('branch_id', $user->branch_id);
                        })
                        ->orderBy('sale_date', 'asc')
                        ->where('sale_date', '>=', Carbon::now()->subDays(30))
                        ->get();

        // ↓ REPLACE your old $totalRevenue with this ↓
        $totalRevenue = Sale::whereHas('user', function($q) use ($user) {
                            $q->where('branch_id', $user->branch_id);
                        })
                        ->whereDate('sale_date', Carbon::today())
                        ->sum('total_sales');

        // ↓ REPLACE your old $chartData with this ↓
        $chartData = $salesHistory->mapWithKeys(function($sale) {
            return [Carbon::parse($sale->sale_date)->format('d M') => $sale->total_sales];
        });

        return view('admin.overview', compact('totalRevenue', 'chartData'));
    }

    // 2. EMPLOYEE LOGIC — leave this part UNCHANGED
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