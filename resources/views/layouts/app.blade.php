<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canteen Inventory System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-900">

    <nav class="bg-indigo-600 shadow-lg p-4">
        <div class="container mx-auto flex justify-between items-center text-white">
            <h1 class="font-bold text-xl tracking-wide">Canteen Management</h1>
            <div class="space-x-6">
                <a href="{{ route('products.index') }}" class="hover:text-indigo-200 transition">Products</a>
                <a href="{{ route('suppliers.index') }}" class="hover:text-indigo-200 transition">Suppliers</a>
                <a href="{{ route('stock.create') }}" class="bg-white text-indigo-600 px-4 py-2 rounded-lg font-bold shadow-sm hover:bg-indigo-50">Record Stock</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto mt-10 px-4">
        @yield('content')
    </main>

</body>
</html>