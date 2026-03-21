@extends('layouts.app')

@section('content')
<div class="p-8">

    {{-- Success / Error Alerts --}}
    @if($errors->any())
    <div class="mb-6 px-5 py-4 rounded-xl text-sm font-semibold" style="background-color: #fee2e2; border-left: 4px solid #ef4444; color: #991b1b;">
        <p class="font-bold mb-1">Could not create account:</p>
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if(session('success'))
    <div class="mb-6 px-5 py-4 rounded-xl text-sm font-semibold" style="background-color: #d1fae5; border-left: 4px solid #10b981; color: #065f46;">
        {{ session('success') }}
    </div>
    @endif

    {{-- Page Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">User Management</h1>
        <p class="text-slate-400 text-sm mt-1">View and manage all system accounts</p>
    </div>

    {{-- Add New Employee Form --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-6">
        <h3 class="font-bold text-slate-800 mb-4">Add New Employee</h3>
        <form action="{{ route('users.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-widest mb-2" style="color: #475569;">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full rounded-xl px-4 py-2.5 text-sm border border-slate-200 focus:outline-none focus:ring-2 focus:border-transparent"
                    style="focus-ring-color: #10b981;">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-widest mb-2" style="color: #475569;">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required
                    class="w-full rounded-xl px-4 py-2.5 text-sm border border-slate-200 focus:outline-none focus:ring-2">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-widest mb-2" style="color: #475569;">Temporary Password</label>
                <input type="password" name="password" required
                    class="w-full rounded-xl px-4 py-2.5 text-sm border border-slate-200 focus:outline-none focus:ring-2">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-widest mb-2" style="color: #475569;">Hourly Wage (RM)</label>
                <input type="number" name="hourly_wage" step="0.01" value="{{ old('hourly_wage', '0.00') }}" required
                    class="w-full rounded-xl px-4 py-2.5 text-sm border border-slate-200 focus:outline-none focus:ring-2">
            </div>
            <button type="submit"
                class="w-full py-2.5 rounded-xl text-sm font-bold uppercase tracking-widest transition-all active:scale-95"
                style="background-color: #1a1a2e; color: #10b981;"
                onmouseover="this.style.backgroundColor='#2d2d4e';"
                onmouseout="this.style.backgroundColor='#1a1a2e';">
                + Create Account
            </button>
        </form>
    </div>

    {{-- Users Table --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <p class="font-bold text-slate-800">All Accounts</p>
            <p class="text-xs text-slate-400 mt-0.5">Manage employee wages and access</p>
        </div>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr style="background-color: #f8fafc;">
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-widest" style="color: #64748b;">Username</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-widest" style="color: #64748b;">Name</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-widest" style="color: #64748b;">Role</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-widest text-center" style="color: #64748b;">Actions & Wage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="border-t border-slate-50 hover:bg-slate-50 transition">
                    <td class="px-6 py-4 text-sm font-medium text-slate-700">{{ $user->username }}</td>
                    <td class="px-6 py-4 text-sm text-slate-600">{{ $user->name }}</td>
                    <td class="px-6 py-4">
                        @if($user->role === 'admin')
                            <span class="px-3 py-1 rounded-full text-xs font-bold" style="background-color: #ede9fe; color: #4c1d95;">Admin</span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold" style="background-color: #d1fae5; color: #065f46;">Employee</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($user->role === 'employee')
                            <div class="flex items-center justify-center gap-2">
                                <form action="{{ route('users.update', $user->id) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="hourly_wage" value="{{ $user->hourly_wage }}" step="0.01"
                                        class="text-xs border border-slate-200 rounded-lg p-2 w-20 focus:outline-none focus:ring-2">
                                    <input type="password" name="password" placeholder="New Password"
                                        class="text-xs border border-slate-200 rounded-lg p-2 w-32 focus:outline-none focus:ring-2">
                                    <button type="submit"
                                        class="px-4 py-2 rounded-lg text-xs font-bold uppercase transition-all active:scale-95"
                                        style="background-color: #d1fae5; color: #065f46;"
                                        onmouseover="this.style.backgroundColor='#6ee7b7';"
                                        onmouseout="this.style.backgroundColor='#d1fae5';">
                                        Update
                                    </button>
                                </form>
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to remove this employee?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-4 py-2 rounded-lg text-xs font-bold uppercase transition-all active:scale-95"
                                        style="background-color: #fee2e2; color: #991b1b;"
                                        onmouseover="this.style.backgroundColor='#fca5a5';"
                                        onmouseout="this.style.backgroundColor='#fee2e2';">
                                        Remove
                                    </button>
                                </form>
                            </div>
                        @else
                            <span class="text-xs italic" style="color: #94a3b8;">Admin Account</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection