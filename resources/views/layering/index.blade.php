@extends('layouts.app')

@section('title', 'Interactive Layering Lab — NAEZE Perfumes')

@section('content')
    @php
        $fallbackImages = [
            'images/naeze/bottle_noir_faceted_1795964949523.jpg',
            'images/naeze/bottle_ivory_minimal_1795964948866.jpg',
            'images/naeze/bottle_obsidian_dark_1795964947527.jpg',
            'images/naeze/bottle_atelier_duo_1795964950688.jpg',
        ];
    @endphp

    <!-- Intro Header -->
    <section class="border-b border-neutral-200 bg-stone-50">
        <div class="mx-auto max-w-[1440px] px-5 py-14 sm:px-8 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7">
                <p class="text-[11px] tracking-[0.2em] text-neutral-500 uppercase">Bespoke Scent Architecture</p>
                <h1 class="mt-3 font-editorial text-4xl sm:text-6xl font-light text-neutral-950 leading-tight">
                    The NAEZE Layering Lab
                </h1>
                <p class="mt-4 text-sm text-neutral-600 max-w-xl leading-relaxed">
                    Choose two distinct NAEZE extraits—an anchoring base flacon and a contrasting top accent. Our atelier engine synthesizes their combined perfume accord, note pyramid, and exact spray ratio.
                </p>
            </div>
            <div class="lg:col-span-5">
                <div class="aspect-[16/9] overflow-hidden border border-neutral-200 bg-neutral-100">
                    <img src="{{ asset('images/naeze/bottle_atelier_duo_1795964950688.jpg') }}"
                         alt="NAEZE Layering Duo"
                         class="h-full w-full object-cover grayscale contrast-[1.04]">
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-[1440px] px-5 py-14 sm:px-8 lg:px-12">
        @if($products->count() < 2)
            <div class="border border-neutral-200 bg-stone-50 p-12 text-center">
                <h2 class="font-editorial text-3xl text-neutral-950">At Least Two Perfumes Required</h2>
                <p class="mt-2 text-xs text-neutral-500">Add two or more perfumes to your catalog to unlock two-bottle layering.</p>
            </div>
        @else
            <!-- Curated Quick-Select Pairings -->
            <div class="mb-14">
                <p class="text-[11px] tracking-[0.18em] text-neutral-400 uppercase mb-4">Atelier Suggested Duos (Click to Select)</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($curatedPairings as $pair)
                        <button type="button"
                                onclick="selectCuratedDuo('{{ strtolower($pair['base']) }}', '{{ strtolower($pair['accent']) }}')"
                                class="text-left border border-neutral-200 bg-white p-5 hover:border-neutral-950 transition">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] tracking-[0.16em] text-neutral-400 uppercase">{{ $pair['title'] }}</span>
                                <span class="font-mono-num text-[11px] text-neutral-950">{{ $pair['base'] }} &times; {{ $pair['accent'] }}</span>
                            </div>
                            <p class="mt-2 text-xs text-neutral-600 leading-relaxed">{{ $pair['note'] }}</p>
                        </button>
                    @endforeach
                </div>
            </div>

            <form action="{{ route('layering.blend') }}" method="POST" class="space-y-16">
                @csrf

                <!-- STEP 01: SELECT BASE BOTTLE -->
                <div>
                    <div class="border-b border-neutral-200 pb-4 mb-6 flex flex-wrap items-baseline justify-between gap-2">
                        <div class="flex items-baseline gap-3">
                            <span class="font-mono-num text-xs text-neutral-400">01</span>
                            <h2 class="font-editorial text-3xl sm:text-4xl font-light text-neutral-950">Select Anchor Base Perfume</h2>
                        </div>
                        <span class="text-[11px] tracking-[0.14em] text-neutral-500 uppercase">Sprayed First · Forms Deep Foundation</span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">
                        @foreach($products as $index => $product)
                            @php
                                $imgUrl = !empty($product->image)
                                    ? (\Illuminate\Support\Str::startsWith($product->image, ['http', 'images/', '/']) ? asset($product->image) : asset('storage/' . $product->image))
                                    : asset($fallbackImages[$index % count($fallbackImages)]);
                            @endphp
                            <label class="cursor-pointer block">
                                <input type="radio"
                                       name="base_product_id"
                                       value="{{ $product->id }}"
                                       data-name="{{ strtolower($product->name) }}"
                                       class="peer sr-only base-radio"
                                       {{ $index === 0 ? 'checked' : '' }}
                                       required>
                                <div class="h-full border border-neutral-200 bg-white transition peer-checked:border-neutral-950 peer-checked:ring-1 peer-checked:ring-neutral-950 hover:border-neutral-400 flex flex-col">
                                    <div class="aspect-[3/4] w-full overflow-hidden bg-neutral-100">
                                        <img src="{{ $imgUrl }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                    </div>
                                    <div class="p-4 flex-1 flex flex-col justify-between">
                                        <div>
                                            <span class="block text-[10px] tracking-[0.14em] text-neutral-400 uppercase">
                                                {{ $product->gender_category ?? 'Unisex' }}
                                            </span>
                                            <span class="mt-1 block font-editorial text-2xl text-neutral-950">
                                                {{ $product->name }}
                                            </span>
                                        </div>
                                        <span class="font-mono-num mt-3 block text-xs text-neutral-600">
                                            RM {{ number_format($product->price, 2) }}
                                        </span>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- STEP 02: SELECT ACCENT BOTTLE -->
                <div>
                    <div class="border-b border-neutral-200 pb-4 mb-6 flex flex-wrap items-baseline justify-between gap-2">
                        <div class="flex items-baseline gap-3">
                            <span class="font-mono-num text-xs text-neutral-400">02</span>
                            <h2 class="font-editorial text-3xl sm:text-4xl font-light text-neutral-950">Select Accent Top Perfume</h2>
                        </div>
                        <span class="text-[11px] tracking-[0.14em] text-neutral-500 uppercase">Layered Overtop · Adds Lift &amp; Contrast</span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">
                        @foreach($products as $index => $product)
                            @php
                                $imgUrl = !empty($product->image)
                                    ? (\Illuminate\Support\Str::startsWith($product->image, ['http', 'images/', '/']) ? asset($product->image) : asset('storage/' . $product->image))
                                    : asset($fallbackImages[$index % count($fallbackImages)]);
                            @endphp
                            <label class="cursor-pointer block">
                                <input type="radio"
                                       name="accent_product_id"
                                       value="{{ $product->id }}"
                                       data-name="{{ strtolower($product->name) }}"
                                       class="peer sr-only accent-radio"
                                       {{ $index === 1 ? 'checked' : '' }}
                                       required>
                                <div class="h-full border border-neutral-200 bg-white transition peer-checked:border-neutral-950 peer-checked:ring-1 peer-checked:ring-neutral-950 hover:border-neutral-400 flex flex-col">
                                    <div class="aspect-[3/4] w-full overflow-hidden bg-neutral-100">
                                        <img src="{{ $imgUrl }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                    </div>
                                    <div class="p-4 flex-1 flex flex-col justify-between">
                                        <div>
                                            <span class="block text-[10px] tracking-[0.14em] text-neutral-400 uppercase">
                                                {{ $product->gender_category ?? 'Unisex' }}
                                            </span>
                                            <span class="mt-1 block font-editorial text-2xl text-neutral-950">
                                                {{ $product->name }}
                                            </span>
                                        </div>
                                        <span class="font-mono-num mt-3 block text-xs text-neutral-600">
                                            RM {{ number_format($product->price, 2) }}
                                        </span>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Synthesize CTA -->
                <div class="border-t border-neutral-200 pt-8 text-center">
                    <button type="submit" class="w-full sm:w-auto bg-neutral-950 text-white px-12 py-4 text-xs tracking-[0.2em] uppercase hover:bg-neutral-800 transition">
                        Synthesize Perfume Accord &rarr;
                    </button>
                </div>
            </form>
        @endif
    </section>

    <script>
        function selectCuratedDuo(baseName, accentName) {
            document.querySelectorAll('.base-radio').forEach(function (radio) {
                if (radio.dataset.name === baseName) radio.checked = true;
            });
            document.querySelectorAll('.accent-radio').forEach(function (radio) {
                if (radio.dataset.name === accentName) radio.checked = true;
            });
        }
    </script>
@endsection