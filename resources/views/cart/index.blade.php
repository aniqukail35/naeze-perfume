@extends('layouts.app')

@section('title', 'Shopping Bag — NAEZE Perfumes')

@section('content')
    <div class="mx-auto max-w-[1440px] px-5 py-14 sm:px-8 lg:px-12">
        <div class="border-b border-neutral-200 pb-6 mb-10 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <p class="text-[11px] tracking-[0.18em] text-neutral-500 uppercase">Your Selection</p>
                <h1 class="mt-2 font-editorial text-4xl sm:text-5xl font-light text-neutral-950">Shopping Bag</h1>
            </div>
            <a href="{{ url('/#collection') }}" class="text-xs tracking-[0.14em] text-neutral-600 uppercase hover:text-neutral-950 underline underline-offset-4">
                Continue Exploring
            </a>
        </div>

        @if(empty($cart))
            <div class="border border-neutral-200 bg-stone-50 py-20 px-6 text-center">
                <h2 class="font-editorial text-3xl font-light text-neutral-950">Your Bag Is Empty</h2>
                <p class="mt-3 text-sm text-neutral-500 max-w-md mx-auto">
                    Explore our permanent collection of small-batch extraits or take the Fragrance Personality Quiz to find your signature scent.
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    <a href="{{ url('/#collection') }}" class="bg-neutral-950 px-7 py-3.5 text-xs tracking-[0.16em] text-white uppercase hover:bg-neutral-800 transition">
                        Explore Perfumes
                    </a>
                    <a href="{{ url('/quiz') }}" class="border border-neutral-950 px-7 py-3.5 text-xs tracking-[0.16em] text-neutral-950 uppercase hover:bg-neutral-950 hover:text-white transition">
                        Take Scent Quiz
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
                <!-- Bag Line Items -->
                <div class="lg:col-span-8 divide-y divide-neutral-200 border-t border-b border-neutral-200">
                    @foreach($cart as $id => $item)
                        @php
                            $itemImg = !empty($item['image'])
                                ? (\Illuminate\Support\Str::startsWith($item['image'], ['http', 'images/', '/']) ? asset($item['image']) : asset('storage/' . $item['image']))
                                : asset('images/naeze/bottle_noir_faceted_1795964949523.jpg');
                        @endphp
                        <div class="py-6 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                            <div class="flex items-center gap-5">
                                <div class="h-24 w-20 shrink-0 overflow-hidden bg-neutral-100 border border-neutral-200">
                                    <img src="{{ $itemImg }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover grayscale">
                                </div>
                                <div>
                                    <a href="{{ route('products.show', $id) }}" class="font-editorial text-2xl text-neutral-950 hover:underline underline-offset-4">
                                        {{ $item['name'] }}
                                    </a>
                                    <p class="mt-1 text-[11px] tracking-[0.14em] text-neutral-500 uppercase">
                                        {{ $item['gender_category'] ?? 'Unisex' }} &middot; 50ml Extrait
                                    </p>
                                    <p class="font-mono-num mt-2 text-xs text-neutral-700">
                                        RM {{ number_format($item['price'], 2) }} each
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-5">
                                <!-- Update Quantity -->
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="50"
                                           class="font-mono-num w-16 border border-neutral-300 px-2.5 py-1.5 text-center text-xs focus:border-neutral-950 focus:outline-none">
                                    <button type="submit" class="border border-neutral-300 px-3 py-1.5 text-[10px] tracking-[0.14em] uppercase hover:border-neutral-950 transition">
                                        Update
                                    </button>
                                </form>

                                <!-- Subtotal -->
                                <div class="font-mono-num text-sm font-medium text-neutral-950 min-w-[88px] text-right">
                                    RM {{ number_format($item['price'] * $item['quantity'], 2) }}
                                </div>

                                <!-- Remove -->
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[11px] tracking-[0.12em] text-neutral-400 uppercase hover:text-red-700 transition">
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Order Summary Sidebar -->
                <div class="lg:col-span-4">
                    <div class="border border-neutral-200 bg-stone-50 p-7">
                        <h2 class="font-editorial text-2xl font-light text-neutral-950 border-b border-neutral-200 pb-4">
                            Order Summary
                        </h2>

                        <div class="mt-5 space-y-3 text-sm">
                            <div class="flex justify-between text-neutral-600">
                                <span>Subtotal</span>
                                <span class="font-mono-num text-neutral-950">RM {{ number_format($total, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-neutral-600">
                                <span>Shipping</span>
                                <span class="font-mono-num text-neutral-950">
                                    {{ $total >= 150 ? 'Complimentary' : 'Calculated at fulfillment' }}
                                </span>
                            </div>
                        </div>

                        <div class="mt-6 border-t border-neutral-200 pt-5 flex justify-between items-baseline">
                            <span class="text-xs tracking-[0.16em] text-neutral-950 uppercase font-semibold">Total</span>
                            <span class="font-mono-num text-xl font-medium text-neutral-950">
                                RM {{ number_format($total, 2) }}
                            </span>
                        </div>

                        @auth
                            <form action="{{ route('cart.checkout') }}" method="POST" class="mt-7">
                                @csrf
                                <button type="submit" class="w-full bg-neutral-950 py-4 text-xs tracking-[0.18em] text-white uppercase hover:bg-neutral-800 transition">
                                    Place Order &rarr;
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="mt-7 block w-full bg-neutral-950 py-4 text-center text-xs tracking-[0.18em] text-white uppercase hover:bg-neutral-800 transition">
                                Sign In to Checkout &rarr;
                            </a>
                        @endauth

                        <p class="mt-4 text-[11px] leading-relaxed text-neutral-500 text-center">
                            Stock is reserved immediately upon order confirmation. Track fulfillment live under My Orders.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection