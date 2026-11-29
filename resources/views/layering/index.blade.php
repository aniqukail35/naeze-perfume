@extends('layouts.app')

@section('title', 'Interactive Layering Lab — NAEZE Perfumes')

@section('content')
    <!-- Minimal Editorial Intro Banner -->
    <section class="border-b border-neutral-200 bg-stone-50">
        <div class="mx-auto max-w-[1440px] px-5 py-14 sm:px-8 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7">
                <p class="text-[11px] tracking-[0.2em] text-neutral-500 uppercase">Bespoke Scent Architecture</p>
                <h1 class="mt-3 font-editorial text-4xl sm:text-6xl font-light text-neutral-950 leading-tight">
                    The NAEZE Layering Lab
                </h1>
                <p class="mt-4 text-sm text-neutral-600 max-w-xl leading-relaxed">
                    Select one opening top note, one expressive heart note, and one anchoring base note. Our atelier engine will synthesize your custom accord and recommend two NAEZE bottles designed to layer seamlessly together.
                </p>
            </div>
            <div class="lg:col-span-5">
                <div class="aspect-[16/9] overflow-hidden border border-neutral-200 bg-neutral-100">
                    <img src="{{ asset('images/naeze/bottle_atelier_duo_1795964950688.jpg') }}"
                         alt="NAEZE Layering Lab Flacons"
                         class="h-full w-full object-cover grayscale contrast-[1.04]">
                </div>
            </div>
        </div>
    </section>

    <!-- 3-Tier Fragrance Pyramid Selector -->
    <section class="mx-auto max-w-5xl px-5 py-16 sm:px-8">
        <form action="{{ route('layering.blend') }}" method="POST" class="space-y-14">
            @csrf

            <!-- Tier 01: Top Notes -->
            <div>
                <div class="border-b border-neutral-200 pb-4 mb-6 flex items-baseline justify-between">
                    <div class="flex items-baseline gap-3">
                        <span class="font-mono-num text-xs text-neutral-400">01</span>
                        <h2 class="font-editorial text-3xl font-light text-neutral-950">Top Note</h2>
                    </div>
                    <span class="text-[11px] tracking-[0.14em] text-neutral-400 uppercase">First Impression · 0–15 Mins</span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach($topNotes as $note)
                        <label class="cursor-pointer block">
                            <input type="radio" name="top_note" value="{{ $note }}" class="peer sr-only" {{ $loop->first ? 'checked' : '' }} required>
                            <div class="border border-neutral-200 bg-white px-5 py-6 text-center transition peer-checked:border-neutral-950 peer-checked:bg-neutral-950 peer-checked:text-white hover:border-neutral-400">
                                <span class="font-mono-num block text-[10px] tracking-[0.16em] uppercase opacity-50 mb-2">Top</span>
                                <span class="font-editorial text-xl tracking-wide">{{ $note }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Tier 02: Heart Notes -->
            <div>
                <div class="border-b border-neutral-200 pb-4 mb-6 flex items-baseline justify-between">
                    <div class="flex items-baseline gap-3">
                        <span class="font-mono-num text-xs text-neutral-400">02</span>
                        <h2 class="font-editorial text-3xl font-light text-neutral-950">Heart Note</h2>
                    </div>
                    <span class="text-[11px] tracking-[0.14em] text-neutral-400 uppercase">Core Character · 15 Mins–4 Hrs</span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach($heartNotes as $note)
                        <label class="cursor-pointer block">
                            <input type="radio" name="heart_note" value="{{ $note }}" class="peer sr-only" {{ $loop->first ? 'checked' : '' }} required>
                            <div class="border border-neutral-200 bg-white px-5 py-6 text-center transition peer-checked:border-neutral-950 peer-checked:bg-neutral-950 peer-checked:text-white hover:border-neutral-400">
                                <span class="font-mono-num block text-[10px] tracking-[0.16em] uppercase opacity-50 mb-2">Heart</span>
                                <span class="font-editorial text-xl tracking-wide">{{ $note }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Tier 03: Base Notes -->
            <div>
                <div class="border-b border-neutral-200 pb-4 mb-6 flex items-baseline justify-between">
                    <div class="flex items-baseline gap-3">
                        <span class="font-mono-num text-xs text-neutral-400">03</span>
                        <h2 class="font-editorial text-3xl font-light text-neutral-950">Base Note</h2>
                    </div>
                    <span class="text-[11px] tracking-[0.14em] text-neutral-400 uppercase">Lasting Dry-Down · 4–12 Hrs</span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach($baseNotes as $note)
                        <label class="cursor-pointer block">
                            <input type="radio" name="base_note" value="{{ $note }}" class="peer sr-only" {{ $loop->first ? 'checked' : '' }} required>
                            <div class="border border-neutral-200 bg-white px-5 py-6 text-center transition peer-checked:border-neutral-950 peer-checked:bg-neutral-950 peer-checked:text-white hover:border-neutral-400">
                                <span class="font-mono-num block text-[10px] tracking-[0.16em] uppercase opacity-50 mb-2">Base</span>
                                <span class="font-editorial text-xl tracking-wide">{{ $note }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Compose CTA -->
            <div class="pt-4 text-center">
                <button type="submit" class="w-full sm:w-auto bg-neutral-950 text-white px-12 py-4 text-xs tracking-[0.2em] uppercase hover:bg-neutral-800 transition">
                    Synthesize Custom Accord &rarr;
                </button>
            </div>
        </form>
    </section>
@endsection