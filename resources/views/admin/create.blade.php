@extends('layouts.app')

@section('content')
<div class="p-8">
    <h1 class="text-2xl font-bold mb-6">Add New Employee</h1>
    
    <form action="{{ route('admin.users.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Full Name</label>
                <input type="text" name="name" class="w-full border-slate-200 rounded-lg text-sm" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Assign Branch</label>
                <select name="branch_id" class="w-full border-slate-200 rounded-lg text-sm" required>
                    <option value="">Select Branch...</option>
                    @foreach(\App\Models\Branch::all() as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Hourly Wage (RM)</label>
                <input type="number" step="0.01" name="hourly_wage" class="w-full border-slate-200 rounded-lg text-sm" required>
            </div>
        </div>

        <button type="submit" class="mt-6 bg-emerald-600 text-white px-6 py-2 rounded-lg font-bold">
            Save Employee
        </button>
    </form>
</div>
@endsection
