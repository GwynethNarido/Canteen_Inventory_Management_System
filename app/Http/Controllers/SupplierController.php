<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
 public function index() {
        $suppliers = Supplier::all();
        return view('suppliers.index', compact('suppliers'));
    }
public function show($id) {
    
        $supplier = Supplier::with('products')->findOrFail($id);
        return view('suppliers.show', compact('supplier'));
}
public function store(Request $request) {
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'supplier_id' => 'required|exists:suppliers,id',
        'quantity' => 'required|integer|min:1', 
        'delivery_reference' => 'required|unique:stock_entries,delivery_reference', 
    ]);

    $product = Product::findOrFail($request->product_id);

   
    $product->suppliers()->attach($request->supplier_id, [
        'quantity' => $request->quantity,
        'delivery_reference' => $request->delivery_reference
    ]);

    
    $product->increment('current_stock', $request->quantity);

    return redirect()->route('products.index')->with('success', 'Stock updated!');
}
}
