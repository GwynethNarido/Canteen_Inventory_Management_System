@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-lg border border-gray-100">
    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Record Product Delivery</h2>

    <form action="{{ route('stock.store') }}" method="POST" class="space-y-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Product</label>
                <select name="product_id" class="w-full p-3 border rounded-lg bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none">
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Supplier</label>
                <select name="supplier_id" class="w-full p-3 border rounded-lg bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none">
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->supplier_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Quantity</label>
                <input type="number" name="quantity" min="1" required 
                       class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" 
                       placeholder="Enter amount">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Delivery Reference</label>
                <input type="text" name="delivery_reference" required 
                       class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('delivery_reference') border-red-500 @enderror" 
                       placeholder="e.g. REF-101">
                @error('delivery_reference')
                    <p class="text-red-500 text-xs mt-1">This reference code is already used.</p>
                @enderror
            </div>
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-lg shadow-md transition-all active:scale-95">
            Submit Delivery & Update Stock
        </button>
    </form>
</div>
@endsection