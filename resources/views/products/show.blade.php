@extends('layouts.app')

@section('title', $product->name . ' — NAEZE Perfumes')

@section('content')
    @php
        $fallbackImages = [
            'images/naeze/bottle_noir_faceted_1795964949523.jpg',
            'images/naeze/bottle_ivory_minimal_1795964948866.jpg',
            'images/naeze/bottle_obsidian_dark_1795964947527.jpg',
            'images/naeze/bottle_atelier_duo_1795964950688.jpg',
        ];
        if (!empty($product->image)) {
            $imgUrl = \Illuminate\Support\Str::startsWith($product->image, ['http', 'images/', '/'])
                ? asset($product->image)
                : asset('storage/' . $product->image);
        } else {
            $imgUrl = asset($fallbackImages[$product->id \% count($fallbackImages)]);
        }
        $inStock = !isset($product->stock) \vert{}\vert{}$product->stock > 0;
    @endphp

    <div class="mx-auto max-w-[1440px] px-5 py-10 sm:px-8 lg:px-12">
        <!-- Breadcrumb -->
        <div class="mb-8 flex items-center gap-2 text-[11px] tracking-[0.14em] text-neutral-500 uppercase">
            <a href="{{ url('/') }}" class="hover:text-neutral-950">Home</a>
            <span>/</span>
            <a href="{{ url('/#collection') }}" class="hover:text-neutral-950">Collection</a>
            <span>/</span>
            <span class="text-neutral-950">{{ $product->name }}</span>
        </div>

        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-16">
            <!-- Left: Monochrome Bottle Editorial Photo -->
            <div class="lg:col-span-6">
                <div class="aspect-[4/5] w-full overflow-hidden bg-neutral-100 border border-neutral-200">
                    <img src="{{ $imgUrl }}"
                         alt="{{ $product->name }}"
                         class="h-full w-full object-cover grayscale contrast-[1.04] hover:grayscale-0 transition duration-700">
                </div>
            </div>

            <!-- Right: Perfume Info & Add to Bag -->
            <div class="flex flex-col justify-center lg:col-span-6">
                <p class="font-mono-num text-[11px] tracking-[0.18em] text-neutral-500 uppercase">
                    Extrait de Parfum &middot; {{ $product->gender_category ?? 'Unisex' }} &middot; 50ml
                </p>

                <h1 class="mt-3 font-editorial text-5xl sm:text-6xl font-light text-neutral-950 leading-none">
                    {{ $product->name }}
                </h1>

                <div class="mt-6 flex items-center gap-5 border-y border-neutral-200 py-5">
                    <span class="font-mono-num text-2xl text-neutral-950">
                        RM {{ number_format($product->price, 2) }}
                    </span>

                    @if(!$inStock)
                        <span class="bg-neutral-950 px-3 py-1 text-[10px] tracking-[0.14em] text-white uppercase">
                            Sold Out
                        </span>
                    @elseif(isset($product->stock) &&$product->stock <= 5)
                        <span class="border border-neutral-950 px-3 py-1 text-[10px] tracking-[0.14em] text-neutral-950 uppercase">
                            Only {{ $product->stock }} Left
                        </span>
                    @else
                        <span class="text-[11px] tracking-[0.14em] text-neutral-500 uppercase">
                            In Stock &middot; Ready to Ship
                        </span>
                    @endif
                </div>

                <div class="mt-7">
                    <h2 class="text-[11px] font-medium tracking-[0.16em] text-neutral-400 uppercase font-sans">
                        Olfactory Notes &amp; Character
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-neutral-700">
                        {{ $product->description ?: 'A small-batch extrait de parfum crafted by NAEZE for quiet presence and lasting sillage.' }}
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="mt-10 space-y-3">
                    @if($inStock)
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-neutral-950 py-4 text-xs tracking-[0.18em] text-white uppercase hover:bg-neutral-800 transition">
                                Add to Bag — RM {{ number_format($product->price, 2) }}
                            </button>
                        </form>
                    @else
                        <button disabled class="w-full border border-neutral-200 bg-neutral-100 py-4 text-xs tracking-[0.18em] text-neutral-400 uppercase cursor-not-allowed">
                            Currently Out of Stock
                        </button>
                    @endif

                    <a href="{{ url('/layering-lab') }}" class="block w-full border border-neutral-950 py-3.5 text-center text-xs tracking-[0.18em] text-neutral-950 uppercase hover:bg-neutral-950 hover:text-white transition">
                        Pair in Layering Lab
                    </a>
                </div>

                <!-- Concise Specs -->
                <div class="mt-10 grid grid-cols-3 gap-4 border-t border-neutral-200 pt-6 text-center">
                    <div>
                        <span class="block text-[10px] tracking-[0.14em] text-neutral-400 uppercase">Concentration</span>
                        <span class="mt-1 block text-xs font-medium text-neutral-900">Extrait</span>
                    </div>
                    <div class="border-x border-neutral-200">
                        <span class="block text-[10px] tracking-[0.14em] text-neutral-400 uppercase">Longevity</span>
                        <span class="mt-1 block text-xs font-medium text-neutral-900">8 – 12 Hours</span>
                    </div>
                    <div>
                        <span class="block text-[10px] tracking-[0.14em] text-neutral-400 uppercase">Shipping</span>
                        <span class="mt-1 block text-xs font-medium text-neutral-900">Free &gt; RM150</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection