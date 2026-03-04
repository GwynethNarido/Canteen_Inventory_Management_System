@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-1">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <div class="w-16 h-16 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mb-4">
                <span class="text-2xl font-bold">{{ substr($supplier->supplier_name, 0, 1) }}</span>
            </div>
            <h2 class="text-2xl font-bold text-slate-800">{{ $supplier->supplier_name }}</h2>
            <p class="text-indigo-600 font-mono text-sm mb-6">{{ $supplier->supplier_code }}</p>
            
            <div class="space-y-4 border-t pt-6">
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase">Email Address</label>
                    <p class="text-slate-700">{{ $supplier->contact_email }}</p>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase">Phone Number</label>
                    <p class="text-slate-700">{{ $supplier->contact_number }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-800">Delivery History</h3>
            </div>
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Product Supplied</th>
                        <th class="px-6 py-4">Ref #</th>
                        <th class="px-6 py-4 text-right">Quantity</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($supplier->products as $product)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 text-sm text-slate-500">
                            {{ $product->pivot->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 font-medium text-slate-700">
                            {{ $product->product_name }}
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-slate-500">
                            {{ $product->pivot->delivery_reference }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="font-bold text-indigo-600">+{{ $product->pivot->quantity }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @if($supplier->products->isEmpty())
                <div class="p-10 text-center text-slate-400">
                    No delivery history recorded for this supplier.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection