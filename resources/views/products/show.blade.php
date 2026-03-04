    @extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 flex justify-between items-center">
        <div>
            <nav class="text-sm text-slate-400 mb-2">
                <a href="{{ route('products.index') }}" class="hover:text-indigo-600">Dashboard</a> / Product Detail
            </nav>
            <h2 class="text-3xl font-bold text-slate-800">{{ $product->product_name }}</h2>
            <p class="text-indigo-600 font-mono font-medium mt-1">{{ $product->product_code }}</p>
        </div>
        <div class="text-right">
            <p class="text-sm text-slate-400 uppercase font-bold tracking-wider">Current Stock</p>
            <span class="text-4xl font-black {{ $product->current_stock > 0 ? 'text-emerald-500' : 'text-slate-300' }}">
                {{ $product->current_stock }} <small class="text-lg font-normal">Units</small>
            </span>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <h3 class="text-lg font-bold text-slate-800">Supply & Delivery History</h3>
            <p class="text-sm text-slate-500">Full breakdown of all suppliers who delivered this product.</p>
        </div>

        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold">
                <tr>
                    <th class="px-6 py-4">Delivery Date</th>
                    <th class="px-6 py-4">Supplier Name</th>
                    <th class="px-6 py-4">Reference No.</th>
                    <th class="px-6 py-4 text-right">Quantity Received</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($product->suppliers as $supplier)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4 text-sm text-slate-600">
                        {{ $supplier->pivot->created_at->format('M d, Y - h:i A') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-slate-700">{{ $supplier->supplier_name }}</div>
                        <div class="text-xs text-slate-400 font-mono">{{ $supplier->supplier_code }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded text-xs font-mono border border-slate-200">
                            {{ $supplier->pivot->delivery_reference }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <span class="text-emerald-600 font-bold">+ {{ number_format($supplier->pivot->quantity) }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                        <div class="flex flex-col items-center">
                            <svg class="w-12 h-12 mb-3 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2-2 0 00-2-2H6a2-2 0 00-2 2v7m16 0v5a2-2 0 01-2 2H6a2-2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <p>No delivery records found for this product.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($product->suppliers->isNotEmpty())
            <tfoot class="bg-slate-50/50 font-bold border-t border-slate-200">
                <tr>
                    <td colspan="3" class="px-6 py-4 text-right text-slate-500 uppercase text-xs tracking-wider">Historical Total</td>
                    <td class="px-6 py-4 text-right text-slate-800 text-lg">
                        {{ number_format($product->suppliers->sum('pivot.quantity')) }} Units
                    </td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection