<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Branch; // Added for cleaner code
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        // Fetch users with branch relationship to show branch names in your table
        $users = User::with('branch')->get();

        return view('admin.users', compact('users'));
    }

    public function create()
    {
        $branches = Branch::all();
        return view('admin.users.create', compact('branches'));
    }

    public function store(Request $request) 
    {
        // 1. Always validate your data first to prevent crashes
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users',
            'password' => 'required|string|min:8',
            'hourly_wage' => 'required|numeric|min:0',
            'branch_id' => 'required|exists:branches,id', // Ensures branch exists
        ]);

        // 2. ONLY ONE create call is needed
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'hourly_wage' => $request->hourly_wage,
            'branch_id' => $request->branch_id, // Links employee to PJ655
            'role' => 'employee',
        ]);

        return redirect()->route('admin.users.index')->with('success', "New employee account created successfully!");
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'password'    => ['nullable', 'string', 'min:8'],
            'hourly_wage' => ['required', 'numeric', 'min:0'],
            'branch_id'   => ['required', 'exists:branches,id'], // Allow updating branch
        ]);

        $user->hourly_wage = $request->hourly_wage;
        $user->branch_id = $request->branch_id; // Added so you can move employees between branches

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', "Account for {$user->name} updated successfully!");
    }

    public function destroy(User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Cannot remove an admin account.');
        }

        $user->delete();
        return back()->with('success', 'Employee removed successfully.');
    }
}