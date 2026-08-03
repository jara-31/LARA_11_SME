<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// REMOVED 'verified' to prevent the silent redirect back to login
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth']) 
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Attendance 
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/clock-in', [AttendanceController::class, 'clockIn'])->name('attendance.clock-in');
    Route::post('/attendance/clock-out', [AttendanceController::class, 'clockOut'])->name('attendance.clock-out');
    Route::get('/attendance-logs', [App\Http\Controllers\AttendanceLogController::class, 'index'])->name('attendance.logs');

    // User Management (Admin only)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');

    // Sales
    Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
    Route::post('/sales', [SalesController::class, 'store'])->name('sales.store');

    //Report 
   Route::get('/reports/payroll', [ReportController::class, 'payroll'])->name('reports.payroll');
Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');

//remove users
Route::delete('/users/{user}', [App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');

// OVERVIEW points to DashboardController
Route::get('/overview', [App\Http\Controllers\DashboardController::class, 'index'])->name('admin.overview');

// USER MANAGEMENT points to UserController
Route::get('/users', [App\Http\Controllers\UserController::class, 'index'])->name('users.index');
});


Route::get('/setup-demo-user', function () {
    try {
        $created = [];

        if (!\App\Models\User::where('username', 'admin02')->exists()) {
            \App\Models\User::create([
                'name' => 'Demo Admin',
                'username' => 'admin02',
                'password' => bcrypt('12345678'),
                'role' => 'admin',
                'branch_id' => null,
            ]);
            $created[] = 'admin02';
        }

        if (!\App\Models\User::where('username', 'emp7003')->exists()) {
            \App\Models\User::create([
                'name' => 'Demo Employee',
                'username' => 'emp7003',
                'password' => bcrypt('12345678'),
                'role' => 'employee',
                'branch_id' => null,
            ]);
            $created[] = 'emp7003';
        }

        return empty($created) ? 'Both users already exist.' : 'Created: ' . implode(', ', $created);
    } catch (\Exception $e) {
        return 'ERROR: ' . $e->getMessage();
    }
});
require __DIR__.'/auth.php';