@extends('layouts.app')

@section('title', $blendName . ' — NAEZE Layering Lab')

@section('content')
    @php
        $fallbackImages = [
            'images/naeze/bottle_obsidian_dark_1795964947527.jpg',
            'images/naeze/bottle_ivory_minimal_1795964948866.jpg',
            'images/naeze/bottle_noir_faceted_1795964949523.jpg',
            'images/naeze/bottle_atelier_duo_1795964950688.jpg',
        ];
    @endphp

    <div class="mx-auto max-w-[1440px] px-5 py-14 sm:px-8 lg:px-12">
        <!-- Top Navigation Row -->
        <div class="border-b border-neutral-200 pb-6 mb-12 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <p class="text-[11px] tracking-[0.2em] text-neutral-500 uppercase">Atelier Formulation</p>
                <h1 class="mt-2 font-editorial text-4xl sm:text-5xl font-light text-neutral-950">
                    {{ $blendName }}
                </h1>
            </div>
            <a href="{{ url('/layering-lab') }}" class="text-xs tracking-[0.14em] text-neutral-600 uppercase hover:text-neutral-950 underline underline-offset-4">
                Compose Another Blend
            </a>
        </div>

        <!-- Custom Accord Dossier -->
        <div class="grid grid-cols-1 lg:grid-cols-12 border border-neutral-200 bg-stone-50 mb-16">
            <div class="lg:col-span-7 p-8 sm:p-12 border-b lg:border-b-0 lg:border-r border-neutral-200 flex flex-col justify-between">
                <div>
                    <span class="font-mono-num inline-block border border-neutral-950 bg-white px-3 py-1 text-[10px] tracking-[0.16em] text-neutral-950 uppercase">
                        {{ $longevity }}
                    </span>
                    <p class="mt-6 text-base leading-relaxed text-neutral-700">
                        {{ $profile }}
                    </p>
                </div>

                <div class="mt-8 border-t border-neutral-200 pt-5 text-xs text-neutral-500">
                    <span class="font-semibold text-neutral-900 uppercase tracking-[0.12em]">Atelier Application Ritual:</span>
                    Apply 2 sprays of the deeper anchor bottle onto warm pulse points first, let settle for 20 seconds, then mist 1 spray of the second bottle lightly over it.
                </div>
            </div>

            <!-- 3-Tier Note Pyramid -->
            <div class="lg:col-span-5 p-8 sm:p-12 bg-white flex flex-col justify-center space-y-6">
                <p class="text-[10px] tracking-[0.18em] text-neutral-400 uppercase">Olfactory Pyramid</p>

                <div class="border-l-2 border-neutral-300 pl-4">
                    <span class="font-mono-num block text-[10px] tracking-[0.16em] text-neutral-400 uppercase">01 · Top Note</span>
                    <span class="font-editorial text-2xl text-neutral-950">{{ $top }}</span>
                </div>

                <div class="border-l-2 border-neutral-600 pl-4">
                    <span class="font-mono-num block text-[10px] tracking-[0.16em] text-neutral-400 uppercase">02 · Heart Note</span>
                    <span class="font-editorial text-2xl text-neutral-950">{{ $heart }}</span>
                </div>

                <div class="border-l-2 border-neutral-950 pl-4">
                    <span class="font-mono-num block text-[10px] tracking-[0.16em] text-neutral-400 uppercase">03 · Base Note</span>
                    <span class="font-editorial text-2xl text-neutral-950">{{ $base }}</span>
                </div>
            </div>
        </div>

        <!-- Recommended NAEZE Duo to Recreate This Blend -->
        <div>
            <div class="mb-8">
                <p class="text-[11px] tracking-[0.18em] text-neutral-500 uppercase">Recommended Layering Duo</p>
                <h2 class="mt-2 font-editorial text-3xl sm:text-4xl font-light text-neutral-950">
                    Recreate This Accord With Two NAEZE Bottles
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($suggestedProducts as $index => $product)
                    @php
                        if (!empty($product->image)) {
                            $imgUrl = \Illuminate\Support\Str::startsWith($product->image, ['http', 'images/', '/'])
                                ? asset($product->image)
                                : asset('storage/' . $product->image);
                        } else {
                            $imgUrl = asset($fallbackImages[$index % count($fallbackImages)]);
                        }
                        $inStock = !isset($product->stock) || $product->stock > 0;
                    @endphp

                    <div class="border border-neutral-200 bg-white grid grid-cols-1 sm:grid-cols-12 overflow-hidden">
                        <a href="{{ route('products.show', $product->id) }}" class="sm:col-span-5 aspect-[3/4] sm:aspect-auto bg-neutral-100 block overflow-hidden">
                            <img src="{{ $imgUrl }}"
                                 alt="{{ $product->name }}"
                                 class="h-full w-full object-cover grayscale contrast-[1.04] hover:grayscale-0 transition duration-500">
                        </a>

                        <div class="sm:col-span-7 p-7 flex flex-col justify-between">
                            <div>
                                <span class="font-mono-num text-[10px] tracking-[0.16em] text-neutral-400 uppercase">
                                    Layer {{ $index === 0 ? '01 · Anchor Base' : '02 · Accent Top' }}
                                </span>

                                <div class="mt-2 flex items-baseline justify-between gap-2">
                                    <a href="{{ route('products.show', $product->id) }}" class="font-editorial text-3xl text-neutral-950 hover:underline underline-offset-4">
                                        {{ $product->name }}
                                    </a>
                                    <span class="font-mono-num text-sm text-neutral-950">
                                        RM {{ number_format($product->price, 2) }}
                                    </span>
                                </div>

                                <p class="mt-1 text-[11px] tracking-[0.14em] text-neutral-400 uppercase">
                                    {{ $product->gender_category ?? 'Unisex' }} &middot; 50ml Extrait
                                </p>

                                <p class="mt-4 text-xs leading-relaxed text-neutral-600 line-clamp-3">
                                    {{ $product->description }}
                                </p>
                            </div>

                            <div class="mt-6 pt-4 border-t border-neutral-100">
                                @if($inStock)
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full bg-neutral-950 py-3 text-[11px] tracking-[0.16em] text-white uppercase hover:bg-neutral-800 transition">
                                            Add {{ $product->name }} to Bag
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="w-full border border-neutral-200 bg-neutral-100 py-3 text-[11px] tracking-[0.16em] text-neutral-400 uppercase cursor-not-allowed">
                                        Out of Stock
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection