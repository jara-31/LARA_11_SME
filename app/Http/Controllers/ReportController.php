<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use App\Models\Sale;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Display the main payroll filter page restricted by Branch
     */
    public function payroll(Request $request)
    {
        $admin = auth()->user();

        // 1. Only get employees who belong to the SAME branch as the logged-in admin
        $employees = User::where('role', 'employee')
                        ->where('branch_id', $admin->branch_id) 
                        ->get();

        $selectedEmployee = null;
        $attendances = collect();
        $totalPayroll = 0;

        // 2. Filter by User (Security Check included)
        if ($request->filled(['user_id', 'month', 'year'])) {
            $selectedEmployee = User::where('branch_id', $admin->branch_id)
                                    ->with('branch')
                                    ->find($request->user_id);
            
            if ($selectedEmployee) {
                $attendances = Attendance::where('user_id', $selectedEmployee->id)
                    ->whereMonth('date', $request->month)
                    ->whereYear('date', $request->year)
                    ->orderBy('date', 'asc')
                    ->get();

                // 3. Calculate hours and pay
                foreach ($attendances as $log) {
                    if ($log->time_in && $log->time_out) {
                        $hours = Carbon::parse($log->time_in)->diffInMinutes(Carbon::parse($log->time_out)) / 60;
                        $totalPayroll += ($hours * $selectedEmployee->hourly_wage);
                    }
                }
            }
        }

        return view('reports.payroll', compact('employees', 'attendances', 'selectedEmployee', 'totalPayroll'));
    }

    /**
     * Generate payroll statement with Branch security
     */
    public function generatePayroll(Request $request)
    {
        $admin = auth()->user();

        // Security: Ensure admin can only generate for their own branch
        $user = User::where('branch_id', $admin->branch_id)
                    ->with('branch')
                    ->findOrFail($request->user_id);

        $attendances = Attendance::where('user_id', $user->id)
            ->whereMonth('date', $request->month)
            ->whereYear('date', $request->year)
            ->orderBy('date', 'asc')
            ->get();

        $totalEarnings = 0;
        foreach ($attendances as $log) {
            if ($log->time_in && $log->time_out) {
                $hours = Carbon::parse($log->time_in)->diffInMinutes(Carbon::parse($log->time_out)) / 60;
                $totalEarnings += ($hours * $user->hourly_wage);
            }
        }

        return view('reports.payroll_statement', compact('user', 'attendances', 'totalEarnings'));
    }

    /**
     * Handle Sales Reports with Branch restriction
     */
    public function sales(Request $request)
    {
        $admin = auth()->user();
        $sales = collect();
        $totalSales = $totalCash = $totalCard = $totalEWallet = 0;

        if ($request->filled(['month', 'year'])) {
            // Only get sales from users in the admin's branch
            $sales = Sale::whereHas('user', function($query) use ($admin) {
                    $query->where('branch_id', $admin->branch_id);
                })
                ->whereMonth('created_at', $request->month)
                ->whereYear('created_at', $request->year)
                ->get();

            foreach ($sales as $sale) {
                $totalSales += $sale->total_sales ?? 0;
                $totalCash += $sale->cash_sales ?? 0;
                $totalCard += $sale->card_sales ?? 0;
                $totalEWallet += $sale->ewallet_sales ?? 0;
            }
        }

        return view('reports.sales', compact('sales', 'totalSales', 'totalCash', 'totalCard', 'totalEWallet'));
    }
}