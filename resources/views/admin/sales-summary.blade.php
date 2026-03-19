@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4">Daily Sales Summary</h2>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-100 text-left text-gray-600 uppercase text-sm">
                    <th class="px-5 py-3 border-b">Date</th>
                    <th class="px-5 py-3 border-b">Employee</th>
                    <th class="px-5 py-3 border-b">Cash (RM)</th>
                    <th class="px-5 py-3 border-b">Card (RM)</th>
                    <th class="px-5 py-3 border-b">E-Wallet (RM)</th>
                    <th class="px-5 py-3 border-b font-bold">Total (RM)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sales as $sale)
                <tr>
                    <td class="px-5 py-4 border-b text-sm">{{ $sale->sale_date }}</td>
                    <td class="px-5 py-4 border-b text-sm">{{ $sale->user->name }}</td>
                    <td class="px-5 py-4 border-b text-sm">{{ number_format($sale->cash_sales, 2) }}</td>
                    <td class="px-5 py-4 border-b text-sm">{{ number_format($sale->card_sales, 2) }}</td>
                    <td class="px-5 py-4 border-b text-sm">{{ number_format($sale->ewallet_sales, 2) }}</td>
                    <td class="px-5 py-4 border-b text-sm font-bold text-green-600">
                        {{ number_format($sale->total_sales, 2) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection