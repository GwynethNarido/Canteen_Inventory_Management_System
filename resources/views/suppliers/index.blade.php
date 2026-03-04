@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-slate-800">Canteen Suppliers</h2>
    </div>

    <table class="w-full text-left">
        <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold">
            <tr>
                <th class="px-6 py-4">Supplier Code</th>
                <th class="px-6 py-4">Supplier Name</th>
                <th class="px-6 py-4">Email</th>
                <th class="px-6 py-4">Contact #</th>
                <th class="px-6 py-4 text-right">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($suppliers as $supplier)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4 font-mono text-indigo-600 text-sm">{{ $supplier->supplier_code }}</td>
                <td class="px-6 py-4 font-medium text-slate-700">{{ $supplier->supplier_name }}</td>
                <td class="px-6 py-4 text-sm text-slate-600">{{ $supplier->contact_email }}</td>
                <td class="px-6 py-4 text-sm text-slate-600">{{ $supplier->contact_number }}</td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('suppliers.show', $supplier->id) }}" class="text-indigo-600 font-semibold hover:text-indigo-800">View Profile</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection