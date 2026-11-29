@extends('layouts.app')

@section('title', 'Your Scent Match — NAEZE Perfumes')

@section('content')
    <div class="mx-auto max-w-[1440px] px-5 py-14 sm:px-8 lg:px-12">
        @if($product)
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
                    $imgUrl = asset($fallbackImages[$product->id % count($fallbackImages)]);
                }
                $inStock = !isset($product->stock) || $product->stock > 0;
            @endphp

            <div class="border-b border-neutral-200 pb-8 mb-12 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <p class="text-[11px] tracking-[0.2em] text-neutral-500 uppercase">Curated Recommendation</p>
                    <h1 class="mt-2 font-editorial text-4xl sm:text-5xl font-light text-neutral-950">
                        Your NAEZE Signature Match
                    </h1>
                </div>
                <a href="{{ url('/quiz') }}" class="text-xs tracking-[0.14em] text-neutral-600 uppercase hover:text-neutral-950 underline underline-offset-4">
                    Retake Quiz
                </a>
            </div>

            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-16 items-start">
                <!-- Left: Bottle Image -->
                <div class="lg:col-span-5">
                    <div class="aspect-[3/4] overflow-hidden bg-neutral-100 border border-neutral-200">
                        <img src="{{ $imgUrl }}"
                             alt="{{ $product->name }}"
                             class="h-full w-full object-cover grayscale contrast-[1.04] hover:grayscale-0 transition duration-700">
                    </div>
                </div>

                <!-- Right: Match Breakdown & Actions -->
                <div class="lg:col-span-7 flex flex-col justify-center">
                    <p class="font-mono-num text-[11px] tracking-[0.18em] text-neutral-500 uppercase">
                        {{ $product->gender_category ?? 'Unisex' }} &middot; 50ml Extrait de Parfum
                    </p>

                    <div class="mt-2 flex flex-wrap items-baseline justify-between gap-4 border-b border-neutral-200 pb-6">
                        <h2 class="font-editorial text-5xl sm:text-6xl font-light text-neutral-950">
                            {{ $product->name }}
                        </h2>
                        <span class="font-mono-num text-2xl text-neutral-950">
                            RM {{ number_format($product->price, 2) }}
                        </span>
                    </div>

                    <p class="mt-6 text-sm leading-relaxed text-neutral-700">
                        {{ $product->description ?: 'Composed to harmonize seamlessly with your lifestyle, projection preference, and daily rhythm.' }}
                    </p>

                    <!-- Captured Profile Summary -->
                    <div class="mt-8 border border-neutral-200 bg-stone-50 p-6">
                        <p class="text-[10px] tracking-[0.18em] text-neutral-400 uppercase mb-4">Your Olfactory Profile</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div class="border-l-2 border-neutral-950 pl-3">
                                <span class="block text-[10px] tracking-[0.12em] text-neutral-400 uppercase">Lifestyle</span>
                                <span class="mt-0.5 block font-medium text-neutral-900">{{ $hobby ?: 'Everyday Refinement' }}</span>
                            </div>
                            <div class="border-l-2 border-neutral-950 pl-3">
                                <span class="block text-[10px] tracking-[0.12em] text-neutral-400 uppercase">Daily Setting</span>
                                <span class="mt-0.5 block font-medium text-neutral-900">{{ $profession ?: 'Modern Professional' }}</span>
                            </div>
                            <div class="border-l-2 border-neutral-950 pl-3">
                                <span class="block text-[10px] tracking-[0.12em] text-neutral-400 uppercase">Projection</span>
                                <span class="mt-0.5 block font-medium text-neutral-900 uppercase">
                                    {{ $intensity === 'bold' ? 'Bold & Intense' : 'Airy & Luminous' }}
                                </span>
                            </div>
                            <div class="border-l-2 border-neutral-950 pl-3">
                                <span class="block text-[10px] tracking-[0.12em] text-neutral-400 uppercase">Priority</span>
                                <span class="mt-0.5 block font-medium text-neutral-900 uppercase">
                                    {{ $priority === 'performance' ? 'All-Day Longevity' : 'Distinctive Scent Profile' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-8 flex flex-col sm:flex-row gap-4">
                        @if($inStock)
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full bg-neutral-950 py-4 px-6 text-xs tracking-[0.18em] text-white uppercase hover:bg-neutral-800 transition">
                                    Add to Bag — RM {{ number_format($product->price, 2) }}
                                </button>
                            </form>
                        @else
                            <button disabled class="flex-1 border border-neutral-200 bg-neutral-100 py-4 px-6 text-xs tracking-[0.18em] text-neutral-400 uppercase cursor-not-allowed">
                                Currently Out of Stock
                            </button>
                        @endif

                        <a href="{{ route('products.show', $product->id) }}" class="border border-neutral-950 py-4 px-7 text-center text-xs tracking-[0.18em] text-neutral-950 uppercase hover:bg-neutral-950 hover:text-white transition">
                            View Full Bottle
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="border border-neutral-200 bg-stone-50 py-16 px-6 text-center">
                <h1 class="font-editorial text-3xl text-neutral-950">No Perfumes Found</h1>
                <p class="mt-2 text-xs text-neutral-500">Add perfumes to your catalog first so the quiz can match a bottle.</p>
                <a href="{{ url('/') }}" class="mt-6 inline-block bg-neutral-950 text-white px-6 py-3 text-xs tracking-[0.16em] uppercase">
                    Return to Storefront
                </a>
            </div>
        @endif
    </div>
@endsection