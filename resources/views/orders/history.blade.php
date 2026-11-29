<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders — Naeze Perfumes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">

    <!-- Top Navbar (matches your Storefront & Cart bar) -->
    <nav class="bg-black text-white px-6 py-4 flex justify-between items-center shadow">
        <a href="{{ url('/') }}" class="text-base font-bold tracking-wider uppercase">
            NAEZE PERFUMES
        </a>

        <div class="flex items-center gap-5 text-sm">
            <a href="{{ url('/') }}" class="text-gray-300 hover:text-white">Storefront</a>
            <a href="{{ url('/scent-quiz') }}" class="text-gray-300 hover:text-white">Scent Quiz</a>
            <a href="{{ url('/layering-lab') }}" class="text-gray-300 hover:text-white">Layering Lab</a>
            <a href="{{ route('orders.history') }}" class="text-white font-semibold underline underline-offset-4">My Orders</a>
            <a href="{{ url('/cart') }}" class="text-gray-300 hover:text-white">Cart</a>
            <span class="text-gray-400 text-xs">Hi, {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="border border-gray-500 hover:border-white px-3 py-1 rounded text-xs">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-10">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">My Order History</h1>
            <p class="text-sm text-gray-500 mt-1">Track your Naeze Perfumes purchases and live delivery status.</p>
        </div>

        @forelse($orders as $order)
            @php
                $badgeColors = [
                    'Pending'    => 'bg-amber-100 text-amber-800',
                    'Processing' => 'bg-blue-100 text-blue-800',
                    'Shipped'    => 'bg-purple-100 text-purple-800',
                    'Completed'  => 'bg-emerald-100 text-emerald-800',
                    'Cancelled'  => 'bg-red-100 text-red-800',
                ];
                $badge = $badgeColors[$order->status] ?? 'bg-gray-100 text-gray-800';

                $steps = ['Pending', 'Processing', 'Shipped', 'Completed'];
                $currentStep = array_search($order->status, $steps);
            @endphp

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 overflow-hidden">
                <!-- Order Header -->
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex flex-wrap justify-between items-center gap-3">
                    <div class="flex flex-wrap items-center gap-6 text-sm">
                        <div>
                            <span class="text-xs text-gray-500 block uppercase">Order ID</span>
                            <span class="font-bold text-gray-900">#{{ $order->id }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500 block uppercase">Date Placed</span>
                            <span class="font-medium text-gray-800">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500 block uppercase">Total</span>
                            <span class="font-bold text-gray-900">RM {{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>

                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badge }}">
                        {{ $order->status }}
                    </span>
                </div>

                <!-- Live Status Progress Tracker -->
                @if($order->status === 'Cancelled')
                    <div class="px-6 py-3 bg-red-50 border-b border-red-100 text-xs text-red-700 font-medium">
                        This order has been cancelled. Please contact support if you need assistance.
                    </div>
                @else
                    <div class="px-6 py-4 border-b border-gray-100">
                        <div class="grid grid-cols-4 gap-2 text-center">
                            @foreach($steps as $index => $step)
                                @php
                                    $isDone = $currentStep !== false && $index <= $currentStep;
                                @endphp
                                <div>
                                    <div class="h-1.5 rounded-full mb-1.5 {{ $isDone ? 'bg-black' : 'bg-gray-200' }}"></div>
                                    <span class="text-xs {{ $isDone ? 'font-semibold text-gray-900' : 'text-gray-400' }}">
                                        {{ $step }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Itemized Perfumes -->
                <div class="px-6 py-4 divide-y divide-gray-100">
                    @foreach($order->items as $item)
                        <div class="py-3 flex justify-between items-center text-sm">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $item->product_name }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ $item->gender_category }} &middot; Qty: {{ $item->quantity }} &times; RM {{ number_format($item->price, 2) }}
                                </p>
                            </div>
                            <p class="font-semibold text-gray-900">
                                RM {{ number_format($item->price * $item->quantity, 2) }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <!-- Empty State -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                <h2 class="text-xl font-bold text-gray-900">No Orders Yet</h2>
                <p class="text-sm text-gray-500 mt-2 mb-6">
                    You haven't placed any orders yet. Discover your signature scent today.
                </p>
                <a href="{{ url('/') }}" class="inline-block bg-black hover:bg-gray-800 text-white text-sm font-semibold px-6 py-2.5 rounded-md transition">
                    Explore Perfumes
                </a>
            </div>
        @endforelse

        <!-- Pagination -->
        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </main>

</body>
</html>