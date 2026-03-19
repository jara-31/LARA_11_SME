@extends ('layouts.app')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-800">Attendance Logs</h1>
        <p class="text-slate-500">Monitor staff clock-in and clock-out activity</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700">Employee</th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700">Date</th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700 text-center">Clock In</th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700 text-center">Clock Out</th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($logs as $log)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-slate-900">{{ $log->user->name }}</div>
                        <div class="text-xs text-slate-500">{{ $log->user->username }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-600">{{ $log->date }}</td>
                    <td class="px-6 py-4 text-sm text-center font-mono text-emerald-600 font-bold">
                        {{ $log->time_in }}
                    </td>
                    <td class="px-6 py-4 text-sm text-center font-mono text-rose-600 font-bold">
                        {{ $log->time_out ?? '--:--:--' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($log->time_out)
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-gray-100 text-gray-600 uppercase">Shift Ended</span>
                        @else
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase animate-pulse">On Duty</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection