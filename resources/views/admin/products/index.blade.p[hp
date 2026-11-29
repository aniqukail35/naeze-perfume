<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products — Naeze Perfumes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">

    <!-- Top Navbar -->
    <nav class="bg-gray-900 text-white px-6 py-4 flex justify-between items-center shadow">
        <div>
            <h1 class="text-lg font-bold tracking-wide">NAEZE PERFUMES — OWNER DASHBOARD</h1>
            <p class="text-xs text-gray-400">Product Catalog &amp; Stock Management</p>
        </div>
        <div class="flex items-center gap-5 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="text-gray-300 hover:text-white">Orders</a>
            <a href="{{ route('admin.products.index') }}" class="text-white font-semibold underline underline-offset-4">Products</a>
            <a href="{{ url('/') }}" class="text-gray-300 hover:text-white">View Storefront</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-red-600 hover:bg-red-700 px-3 py-1.5 rounded text-xs font-semibold">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-8">
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Perfume Inventory</h2>
                <p class="text-sm text-gray-500">Add new fragrances, update prices, or adjust available stock.</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="bg-gray-900 hover:bg-gray-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg">
                + Add New Perfume
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 text-xs uppercase tracking-wider">
                        <th class="py-3.5 px-4">Bottle</th>
                        <th class="py-3.5 px-4">Perfume Name</th>
                        <th class="py-3.5 px-4">Category</th>
                        <th class="py-3.5 px-4">Price</th>
                        <th class="py-3.5 px-4">Stock</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($products as $product)
                        @php
                            $imgSrc = null;
                            if ($product->image) {
                                $imgSrc = \Illuminate\Support\Str::startsWith($product->image, ['http', 'images/', '/'])
                                    ? asset($product->image)
                                    : asset('storage/' . $product->image);
                            }
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4">
                                @if($imgSrc)
                                    <img src="{{ $imgSrc }}" alt="{{ $product->name }}" class="w-12 h-12 object-cover rounded-md border">
                                @else
                                    <div class="w-12 h-12 rounded-md bg-gray-100 flex items-center justify-center text-xs text-gray-400">
                                        No Img
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-gray-900">{{ $product->name }}</div>
                                <div class="text-xs text-gray-500 line-clamp-1 max-w-xs">{{ $product->description }}</div>
                            </td>
                            <td class="py-3 px-4 text-gray-700">{{ $product->gender_category }}</td>
                            <td class="py-3 px-4 font-semibold text-gray-900">RM {{ number_format($product->price, 2) }}</td>
                            <td class="py-3 px-4">
                                @if($product->stock <= 0)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">Out of Stock</span>
                                @elseif($product->stock <= 5)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Low ({{ $product->stock }})</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">{{ $product->stock }} in stock</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right space-x-2">
                                <a href="{{ route('admin.products.edit', $product) }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1.5 rounded-md font-medium">
                                    Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Delete {{ $product->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs px-3 py-1.5 rounded-md font-medium">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-gray-400">
                                No perfumes added yet. Click "+ Add New Perfume" to get started.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            {{ $products->links() }}
        </div>
    </main>

</body>
</html>