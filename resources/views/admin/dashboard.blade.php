<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard — Naeze Perfumes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">

    <!-- Top Navbar -->
    <nav class="bg-gray-900 text-white px-6 py-4 flex justify-between items-center shadow">
        <div>
            <h1 class="text-lg font-bold tracking-wide">NAEZE PERFUMES — OWNER DASHBOARD</h1>
            <p class="text-xs text-gray-400">Centralized Order &amp; Sales Management</p>
        </div>
        <div class="flex items-center gap-5 text-sm">
    <a href="{{ route('admin.dashboard') }}" class="text-white font-semibold underline underline-offset-4">Orders</a>
    <a href="{{ route('admin.products.index') }}" class="text-gray-300 hover:text-white">Products</a>
    <a href="{{ url('/') }}" class="text-gray-300 hover:text-white">View Storefront</a>
    <!-- existing Logout form -->
        </div>
        <div class="flex items-center gap-4 text-sm">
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

        <!-- Flash Success Alert -->
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- KPI Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                <p class="text-xs font-medium text-gray-500 uppercase">Total Revenue</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">RM {{ number_format($totalRevenue, 2) }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                <p class="text-xs font-medium text-gray-500 uppercase">Total Orders</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalOrders }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                <p class="text-xs font-medium text-gray-500 uppercase">Pending Orders</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ $pendingOrders }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                <p class="text-xs font-medium text-gray-500 uppercase">Registered Customers</p>
                <p class="text-2xl font-bold text-indigo-600 mt-1">{{ $totalCustomers }}</p>
            </div>
        </div>

        <!-- Status Filter Tabs -->
        <div class="flex flex-wrap gap-2 mb-5">
            @foreach(['All', 'Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'] as $tab)
                @php
                    $isActive = ($statusFilter ?? 'All') === $tab;
                @endphp
                <a href="{{ route('admin.dashboard', $tab === 'All' ? [] : ['status' => $tab]) }}"
                   class="px-4 py-1.5 rounded-full text-xs font-semibold transition {{ $isActive ? 'bg-gray-900 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-100' }}">
                    {{ $tab }}
                </a>
            @endforeach
        </div>

        <!-- Orders Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 text-xs uppercase tracking-wider">
                        <th class="py-3.5 px-4">Order ID</th>
                        <th class="py-3.5 px-4">Customer</th>
                        <th class="py-3.5 px-4">Purchased Fragrances</th>
                        <th class="py-3.5 px-4">Total</th>
                        <th class="py-3.5 px-4">Date</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Update Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 align-top">
                            <td class="py-4 px-4 font-semibold text-gray-900">#{{ $order->id }}</td>

                            <td class="py-4 px-4">
                                <div class="font-medium text-gray-900">{{ $order->user->name ?? 'Guest' }}</div>
                                <div class="text-xs text-gray-500">{{ $order->user->email ?? '-' }}</div>
                            </td>

                            <td class="py-4 px-4">
                                <ul class="space-y-1 text-xs">
                                    @foreach($order->items as $item)
                                        <li>
                                            <span class="font-semibold">{{ $item->product_name }}</span>
                                            <span class="text-gray-500">({{ $item->gender_category }})</span>
                                            &times; {{ $item->quantity }} —
                                            RM {{ number_format($item->price * $item->quantity, 2) }}
                                        </li>
                                    @endforeach
                                </ul>
                            </td>

                            <td class="py-4 px-4 font-bold text-gray-900">
                                RM {{ number_format($order->total_amount, 2) }}
                            </td>

                            <td class="py-4 px-4 text-xs text-gray-500">
                                {{ $order->created_at->format('d M Y, h:i A') }}
                            </td>

                            <td class="py-4 px-4">
                                @php
                                    $badgeColors = [
                                        'Pending'    => 'bg-amber-100 text-amber-800',
                                        'Processing' => 'bg-blue-100 text-blue-800',
                                        'Shipped'    => 'bg-purple-100 text-purple-800',
                                        'Completed'  => 'bg-emerald-100 text-emerald-800',
                                        'Cancelled'  => 'bg-red-100 text-red-800',
                                    ];
                                    $badge = $badgeColors[$order->status] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badge }}">
                                    {{ $order->status }}
                                </span>
                            </td>

                            <td class="py-4 px-4">
                                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="text-xs border border-gray-300 rounded-md px-2 py-1.5 bg-white">
                                        @foreach(['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'] as $statusOption)
                                            <option value="{{ $statusOption }}" {{ $order->status === $statusOption ? 'selected' : '' }}>
                                                {{ $statusOption }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="bg-gray-900 hover:bg-gray-700 text-white text-xs px-3 py-1.5 rounded-md font-medium">
                                        Save
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-gray-400">
                                No orders found for this filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-5">
            {{ $orders->links() }}
        </div>
    </main>

</body>
</html>