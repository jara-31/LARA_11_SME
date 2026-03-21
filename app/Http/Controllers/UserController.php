<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        // Only fetch users from the same branch as the logged-in admin
        $users = User::with('branch')
                     ->where('branch_id', auth()->user()->branch_id)
                     ->get();

        return view('admin.users', compact('users'));
    }

    public function create()
    {
        $branches = Branch::all();
        return view('admin.users.create', compact('branches'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        // No branch_id needed from form — auto assign admin's branch
        $request->validate([
            'name'        => 'required|string|max:255',
            'username'    => 'required|string|unique:users',
            'password'    => 'required|string|min:8',
            'hourly_wage' => 'required|numeric|min:0',
        ]);

        User::create([
            'name'        => $request->name,
            'username'    => $request->username,
            'password'    => Hash::make($request->password),
            'hourly_wage' => $request->hourly_wage,
            'branch_id'   => auth()->user()->branch_id,
            'role'        => 'employee',
        ]);

        return redirect()->route('users.index')
                         ->with('success', 'New employee account created successfully!');
    }

    public function update(Request $request, User $user)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        // Security check — admin can only update employees in their own branch
        if ($user->branch_id !== auth()->user()->branch_id) {
            abort(403, 'You cannot edit employees from another branch.');
        }

        $request->validate([
            'password'    => ['nullable', 'string', 'min:8'],
            'hourly_wage' => ['required', 'numeric', 'min:0'],
        ]);

        $user->hourly_wage = $request->hourly_wage;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()
                         ->with('success', "Account for {$user->name} updated successfully!");
    }

    public function destroy(User $user)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        // Security check — admin can only remove employees in their own branch
        if ($user->branch_id !== auth()->user()->branch_id) {
            abort(403, 'You cannot remove employees from another branch.');
        }

        if ($user->role === 'admin') {
            return back()->with('error', 'Cannot remove an admin account.');
        }

        $user->delete();

        return back()->with('success', 'Employee removed successfully.');
    }
}