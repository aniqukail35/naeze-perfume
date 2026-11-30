@extends('layouts.app')

@section('title', 'NAEZE — Scent Is Your Signature')

@section('content')
    <style>
        .naeze-card .naeze-img-default,
        .naeze-card .naeze-img-hover {
            transition: opacity 0.5s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .naeze-card .naeze-img-hover {
            opacity: 0;
        }
        .naeze-card:hover .naeze-img-default {
            opacity: 0;
            transform: scale(1.05);
        }
        .naeze-card:hover .naeze-img-hover {
            opacity: 1;
            transform: scale(1.05);
        }
    </style>

    @php
        $fallbackImages = [
            'images/naeze/bottle_noir_faceted_1795964949523.jpg',
            'images/naeze/bottle_ivory_minimal_1795964948866.jpg',
            'images/naeze/bottle_obsidian_dark_1795964947527.jpg',
            'images/naeze/bottle_atelier_duo_1795964950688.jpg',
        ];
        $fallbackHoverImages = [
            'images/naeze/story_editorial_atelier_1795964948478.jpg',
            'images/naeze/bottle_atelier_duo_1795964950688.jpg',
            'images/naeze/bottle_ivory_minimal_1795964948866.jpg',
            'images/naeze/bottle_obsidian_dark_1795964947527.jpg',
        ];
    @endphp

    <!-- 1. ASYMMETRIC SPLIT-SCREEN HERO -->
    <section class="border-b border-neutral-200 bg-white">
        <div class="mx-auto grid max-w-[1440px] grid-cols-1 items-stretch lg:grid-cols-12">
            <div class="flex flex-col justify-between px-5 py-14 sm:px-8 lg:col-span-6 lg:px-12 lg:py-24">
                <div class="text-xs tracking-[0.18em] text-neutral-500 uppercase">
                    Collection 01 &middot; Extrait de Parfum
                </div>

                <div class="my-10 lg:my-14">
                    <h1 class="font-editorial font-light tracking-[-0.02em] text-neutral-950 leading-[0.98]" style="font-size: clamp(2.85rem, 5.4vw, 4.9rem);">
                        SCENT IS YOUR SIGNATURE.
                    </h1>
                    <p class="mt-7 max-w-md text-[15px] leading-relaxed text-neutral-600">
                        NAEZE is an independent luxury fragrance house built on architectural restraint.
                        Small-batch extraits formulated to sit close to skin and linger long after you leave the room.
                    </p>

                    <div class="mt-10 flex flex-wrap items-center gap-4">
                        <a href="#collection" class="bg-neutral-950 text-white px-7 py-4 text-xs tracking-[0.16em] uppercase hover:bg-neutral-800 transition">
                            Explore Collection &rarr;
                        </a>
                        <a href="{{ url('/quiz') }}" class="border border-neutral-950 text-neutral-950 px-7 py-4 text-xs tracking-[0.16em] uppercase hover:bg-neutral-950 hover:text-white transition">
                            Find Your Match
                        </a>
                    </div>
                </div>

                <div class="flex flex-wrap gap-x-8 gap-y-2 border-t border-neutral-100 pt-6 text-[11px] tracking-[0.14em] text-neutral-500 uppercase">
                    <span>50ml Extrait Concentration</span>
                    <span>{{ $products->count() }} Signature Scents</span>
                    <span>Crafted for Layering</span>
                </div>
            </div>

            <div class="relative min-h-[420px] bg-neutral-100 lg:col-span-6 lg:border-l lg:border-neutral-200">
                <img src="{{ asset('images/naeze/hero_campaign_bottle_1795964946291.jpg') }}"
                     alt="NAEZE Extrait de Parfum Campaign"
                     class="h-full w-full object-cover grayscale contrast-[1.04]">
            </div>
        </div>
    </section>

    <!-- 2. SIGNATURE PERFUME COLLECTION (WITH HOVER CROSSFADE) -->
    <section id="collection" class="mx-auto max-w-[1440px] px-5 py-20 sm:px-8 lg:px-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-neutral-200 pb-8 mb-12">
            <div>
                <p class="text-[11px] tracking-[0.18em] text-neutral-500 uppercase">The Permanent Collection</p>
                <h2 class="mt-2 font-editorial text-4xl sm:text-5xl font-light text-neutral-950">Curated Extraits</h2>
            </div>
            <p class="text-xs text-neutral-500 max-w-sm">
                Hover over any bottle to preview its editorial wear profile, or select a scent to inspect its full note pyramid.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($products as $index => $product)
                @php
                    // Primary studio bottle photo
                    if (!empty($product->image)) {
                        $imgUrl = \Illuminate\Support\Str::startsWith($product->image, ['http', 'images/', '/'])
                            ? asset($product->image)
                            : asset('storage/' . $product->image);
                    } else {
                        $imgUrl = asset($fallbackImages[$index % count($fallbackImages)]);
                    }

                    // Secondary hover / lifestyle photo
                    if (!empty($product->hover_image)) {
                        $hoverImgUrl = \Illuminate\Support\Str::startsWith($product->hover_image, ['http', 'images/', '/'])
                            ? asset($product->hover_image)
                            : asset('storage/' . $product->hover_image);
                    } else {
                        $hoverImgUrl = asset($fallbackHoverImages[$index % count($fallbackHoverImages)]);
                    }
                @endphp

                <div class="flex flex-col">
                    <!-- Dual-Image Crossfade Card -->
                    <a href="{{ route('products.show', $product->id) }}"
                       class="naeze-card relative block aspect-[3/4] w-full overflow-hidden rounded-xl bg-neutral-900">

                        <!-- Layer 1: Default Bottle Image -->
                        <img src="{{ $imgUrl }}"
                             alt="{{ $product->name }}"
                             class="naeze-img-default h-full w-full object-cover">

                        <!-- Layer 2: Hover Lifestyle Image -->
                        <img src="{{ $hoverImgUrl }}"
                             alt="{{ $product->name }} lifestyle view"
                             class="naeze-img-hover absolute inset-0 h-full w-full object-cover">

                        <!-- Layer 3: Bottom Dark Gradient -->
                        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/85 via-black/35 to-transparent"></div>

                        <!-- Sold Out Badge -->
                        @if(isset($product->stock) && $product->stock <= 0)
                            <span class="absolute top-4 right-4 z-10 rounded bg-black/80 px-2.5 py-1 text-[10px] tracking-[0.14em] text-white uppercase">
                                Sold Out
                            </span>
                        @endif

                        <!-- Layer 4: Fixed Bottom-Left Overlay Text -->
                        <div class="absolute inset-x-0 bottom-0 z-10 p-5 text-white">
                            <div class="flex items-center gap-1.5 text-[11px] text-white/90">
                                <span class="tracking-widest">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                                <span class="text-white/75">{{ $product->gender_category ?? 'Unisex' }}</span>
                            </div>

                            <h3 class="mt-1.5 font-sans text-lg font-bold tracking-[0.06em] uppercase text-white">
                                {{ $product->name }}
                            </h3>

                            <div class="mt-0.5 flex items-center justify-between text-xs text-white/80">
                                <span>Extrait de Parfum &middot; 50ml</span>
                                <span class="font-mono-num font-medium text-white">RM {{ number_format($product->price, 2) }}</span>
                            </div>
                        </div>
                    </a>

                    <!-- Add to Bag Button -->
                    <div class="mt-3">
                        @if(!isset($product->stock) || $product->stock > 0)
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="w-full rounded-lg border border-neutral-950 bg-white py-2.5 text-[11px] tracking-[0.16em] uppercase text-neutral-950 hover:bg-neutral-950 hover:text-white transition">
                                    Add to Bag
                                </button>
                            </form>
                        @else
                            <button disabled
                                    class="w-full rounded-lg border border-neutral-200 bg-neutral-100 py-2.5 text-[11px] tracking-[0.16em] uppercase text-neutral-400 cursor-not-allowed">
                                Out of Stock
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center text-sm text-neutral-500">
                    No fragrances in the catalog yet.
                </div>
            @endforelse
        </div>
    </section>

    <!-- 3. EDITORIAL LAYERING LAB & QUIZ CALLOUT -->
    <section class="border-t border-neutral-200 bg-stone-100">
        <div class="mx-auto grid max-w-[1440px] grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-6 min-h-[380px] bg-neutral-200">
                <img src="{{ asset('images/naeze/story_editorial_atelier_1795964948478.jpg') }}"
                     alt="NAEZE Fragrance Layering Atelier"
                     class="h-full w-full object-cover grayscale contrast-[1.04]">
            </div>
            <div class="lg:col-span-6 flex flex-col justify-center px-5 py-16 sm:px-10 lg:px-16">
                <p class="text-[11px] tracking-[0.18em] text-neutral-500 uppercase">Bespoke Scent Architecture</p>
                <h2 class="mt-3 font-editorial text-4xl sm:text-5xl font-light text-neutral-950 leading-tight">
                    Compose Your Own Layering Accord.
                </h2>
                <p class="mt-5 text-sm leading-relaxed text-neutral-600 max-w-md">
                    Not sure where to begin? Take our Personality Scent Quiz for an instant match, or step into the Interactive Layering Lab to blend two NAEZE bottles into a custom signature.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ url('/layering-lab') }}" class="bg-neutral-950 text-white px-6 py-3.5 text-xs tracking-[0.16em] uppercase hover:bg-neutral-800 transition">
                        Open Layering Lab &rarr;
                    </a>
                    <a href="{{ url('/quiz') }}" class="border border-neutral-950 text-neutral-950 px-6 py-3.5 text-xs tracking-[0.16em] uppercase hover:bg-neutral-950 hover:text-white transition">
                        Take Scent Quiz
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection