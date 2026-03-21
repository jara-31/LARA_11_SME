<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SalesController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();
        
        // Admin sees the summary table
        if ($user->role === 'admin') {
            $sales = Sale::with('user')->orderBy('sale_date', 'desc')->get();
            return view('admin.sales-summary', compact('sales'));
        }

        // Employee: Check if they already submitted sales today
        $alreadySubmittedToday = Sale::where('user_id', $user->id)
                                     ->where('sale_date', $today)
                                     ->exists();

        // Pass this variable to your view so you can hide the form
        return view('employee.sales-input', compact('alreadySubmittedToday'));
    }

    public function store(Request $request)
    {
        $today = Carbon::today()->toDateString();
        $userId = Auth::id();

        // 1. Prevent duplicate submission for the same day
        $exists = Sale::where('user_id', $userId)
                      ->where('sale_date', $today)
                      ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'You have already submitted today\'s sales record!');
        }

        // 2. Validate inputs
        $request->validate([
            'cash' => 'required|numeric|min:0',
            'card' => 'required|numeric|min:0',
            'ewallet' => 'required|numeric|min:0',
        ]);

        // 3. Store Data
        Sale::create([
            'user_id' => $userId,
            'product_name' => 'General Sales',
            'amount' => $request->cash + $request->card + $request->ewallet,
            'sale_date' => $today,
            'cash_sales' => $request->cash,
            'card_sales' => $request->card,
            'ewallet_sales' => $request->ewallet,
            'total_sales' => $request->cash + $request->card + $request->ewallet,
        ]);

        return redirect()->back()->with('success', 'Daily sales submitted successfully!');
    }

    public function report(Request $request)
{
    $user = Auth::user();
    $month = $request->input('month', now()->month);
    $year  = $request->input('year',  now()->year);

    $query = Sale::whereMonth('sale_date', $month)
                 ->whereYear('sale_date', $year);

    // ⭐ Filter by branch — each admin only sees their branch's employees
    if ($user->role === 'admin' && $user->branch_id) {
        $query->whereHas('user', function($q) use ($user) {
            $q->where('branch_id', $user->branch_id);
        });
    }

    $sales       = $query->orderBy('sale_date', 'desc')->get();
    $totalSales  = $sales->sum('total_sales');
    $totalCash   = $sales->sum('cash_sales');
    $totalCard   = $sales->sum('card_sales');
    $totalEWallet = $sales->sum('ewallet_sales');

   return view('reports.sales', compact(
    'sales', 'totalSales', 'totalCash', 'totalCard', 'totalEWallet'
));
}
}