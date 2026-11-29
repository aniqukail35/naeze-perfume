@extends('layouts.app')

@section('title', 'My Orders — NAEZE Perfumes')

@section('content')
    <div class="mx-auto max-w-4xl px-5 py-14 sm:px-8">
        <div class="border-b border-neutral-200 pb-6 mb-10">
            <p class="text-[11px] tracking-[0.18em] text-neutral-500 uppercase">Client Account</p>
            <h1 class="mt-2 font-editorial text-4xl sm:text-5xl font-light text-neutral-950">My Order History</h1>
            <p class="mt-2 text-xs text-neutral-500">Track your NAEZE purchases and live fulfillment status.</p>
        </div>

        @forelse($orders as $order)
            @php
                $steps = ['Pending', 'Processing', 'Shipped', 'Completed'];
                $currentStep = array_search($order->status, $steps);
            @endphp

            <div class="mb-8 border border-neutral-200 bg-white">
                <!-- Header Row -->
                <div class="bg-stone-50 px-6 py-4 border-b border-neutral-200 flex flex-wrap justify-between items-center gap-4">
                    <div class="flex flex-wrap gap-8 text-xs">
                        <div>
                            <span class="block text-[10px] tracking-[0.14em] text-neutral-400 uppercase">Order</span>
                            <span class="font-mono-num mt-0.5 block font-semibold text-neutral-950">#NZ-{{ $order->id }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] tracking-[0.14em] text-neutral-400 uppercase">Date Placed</span>
                            <span class="mt-0.5 block text-neutral-800">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] tracking-[0.14em] text-neutral-400 uppercase">Total</span>
                            <span class="font-mono-num mt-0.5 block font-semibold text-neutral-950">RM {{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>

                    <span class="border px-3 py-1 text-[10px] tracking-[0.16em] uppercase {{ $order->status === 'Cancelled' ? 'border-red-300 text-red-700 bg-red-50' : 'border-neutral-950 text-neutral-950 bg-white' }}">
                        {{ $order->status }}
                    </span>
                </div>

                <!-- 4-Step Monochrome Fulfillment Tracker -->
                @if($order->status === 'Cancelled')
                    <div class="px-6 py-3 bg-red-50 border-b border-red-100 text-xs text-red-700">
                        This order has been cancelled. Contact concierge@naeze.com for assistance.
                    </div>
                @else
                    <div class="px-6 py-5 border-b border-neutral-100">
                        <div class="grid grid-cols-4 gap-3 text-center">
                            @foreach($steps as $index => $step)
                                @php $isDone = $currentStep !== false && $index <= $currentStep; @endphp
                                <div>
                                    <div class="h-[3px] mb-2 {{ $isDone ? 'bg-neutral-950' : 'bg-neutral-200' }}"></div>
                                    <span class="text-[10px] tracking-[0.14em] uppercase {{ $isDone ? 'text-neutral-950 font-semibold' : 'text-neutral-400' }}">
                                        {{ $step }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Items -->
                <div class="px-6 py-3 divide-y divide-neutral-100">
                    @foreach($order->items as $item)
                        <div class="py-3.5 flex justify-between items-center text-sm">
                            <div>
                                <p class="font-editorial text-xl text-neutral-950">{{ $item->product_name }}</p>
                                <p class="text-[11px] tracking-[0.1em] text-neutral-500 uppercase">
                                    {{ $item->gender_category ?? 'Unisex' }} &middot; Qty {{ $item->quantity }} &times; RM {{ number_format($item->price, 2) }}
                                </p>
                            </div>
                            <p class="font-mono-num text-xs font-medium text-neutral-950">
                                RM {{ number_format($item->price * $item->quantity, 2) }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="border border-neutral-200 bg-stone-50 py-16 px-6 text-center">
                <h2 class="font-editorial text-3xl font-light text-neutral-950">No Orders Yet</h2>
                <p class="mt-2 text-xs text-neutral-500 mb-7">Discover your signature NAEZE extrait to place your first order.</p>
                <a href="{{ url('/#collection') }}" class="inline-block bg-neutral-950 px-7 py-3.5 text-xs tracking-[0.16em] text-white uppercase hover:bg-neutral-800 transition">
                    Explore Collection
                </a>
            </div>
        @endforelse

        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    </div>
@endsection