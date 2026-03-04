@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="p-6 bg-white border-b border-slate-100 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-slate-800">Inventory Dashboard</h2>
    </div>

    <table class="w-full text-left">
        <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold">
            <tr>
                <th class="px-6 py-4">Code</th>
                <th class="px-6 py-4">Product Name</th>
                <th class="px-6 py-4">Stock Level</th>
                <th class="px-6 py-4">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($products as $product)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4 font-mono text-indigo-600 text-sm">{{ $product->product_code }}</td>
                <td class="px-6 py-4 font-medium text-slate-700">{{ $product->product_name }}</td>
                <td class="px-6 py-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $product->current_stock <= 5 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                        {{ $product->current_stock }} Units
                    </span>
                </td>
                <td class="px-6 py-4">
                    <a href="{{ route('products.show', $product->id) }}" class="text-indigo-600 font-semibold hover:text-indigo-800">View History</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection