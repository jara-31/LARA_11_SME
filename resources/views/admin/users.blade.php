@extends('layouts.app')

@section('content')
<div class="p-8">
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg shadow-sm">
            <p class="font-bold mb-1">Could not create account:</p>
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-r-lg shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 mb-8">
        <h3 class="text-lg font-bold text-slate-800 mb-4">Add New Employee</h3>
        <form action="{{ route('users.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1 uppercase">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full border-gray-300 rounded-lg text-sm focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1 uppercase">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required class="w-full border-gray-300 rounded-lg text-sm focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1 uppercase">Temporary Password</label>
                <input type="password" name="password" required class="w-full border-gray-300 rounded-lg text-sm focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1 uppercase">Hourly Wage (RM)</label>
                <input type="number" name="hourly_wage" step="0.01" value="{{ old('hourly_wage', '0.00') }}" required class="w-full border-gray-300 rounded-lg text-sm focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            
            <button type="submit" 
                    style="background-color: #10b981; color: white; padding: 10px 16px; border-radius: 8px; font-weight: bold; font-size: 12px; border: none; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-transform: uppercase;"
                    onmouseover="this.style.backgroundColor='#059669'"
                    onmouseout="this.style.backgroundColor='#10b981'">
                + Create Account
            </button>
        </form>
    </div>

    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-800">User Management</h1>
        <p class="text-slate-500">View and manage all system accounts</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700">Username</th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700">Name</th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700">Role</th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700 text-center">Actions & Wage</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($users as $user)
                {{-- FIX: Don't put <p> tags directly in <tbody>. Put data in <td> tags --}}
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4 text-sm text-slate-600 font-medium">
                        {{ $user->username }}
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-600">
                        {{ $user->name }}
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ strtoupper($user->role ?? 'USER') }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-center">
                        <div class="flex items-center justify-center space-x-3">
                            @if($user->role === 'employee')
                                <form action="{{ route('users.update', $user->id) }}" method="POST" class="flex items-center space-x-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="hourly_wage" value="{{ $user->hourly_wage }}" step="0.01" 
                                           class="text-xs border-gray-300 rounded-md focus:ring-emerald-500 focus:border-emerald-500 w-20 p-2">
                                    
                                    <input type="password" name="password" placeholder="New Password" 
                                           class="text-xs border-gray-300 rounded-md focus:ring-emerald-500 focus:border-emerald-500 w-32 p-2">
                                    
                                    <button type="submit" 
                                            style="background-color: #10b981; color: white; padding: 8px 16px; border-radius: 8px; font-weight: bold; font-size: 12px; border: none; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                        UPDATE
                                    </button>
                                </form>

                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this employee?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            style="background-color: #ef4444; color: white; padding: 8px 16px; border-radius: 8px; font-weight: bold; font-size: 12px; border: none; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-transform: uppercase;">
                                        Remove
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400 text-xs italic">Admin Account</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection