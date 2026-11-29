@extends('layouts.app')

@section('title', 'Fragrance Personality Quiz — NAEZE Perfumes')

@section('content')
    <div class="mx-auto max-w-4xl px-5 py-14 sm:px-8">
        <!-- Editorial Header -->
        <div class="border-b border-neutral-200 pb-8 mb-12 text-center">
            <p class="text-[11px] tracking-[0.2em] text-neutral-500 uppercase">Olfactory Profiling</p>
            <h1 class="mt-3 font-editorial text-4xl sm:text-6xl font-light text-neutral-950">
                Discover Your Signature
            </h1>
            <p class="mt-4 text-sm text-neutral-600 max-w-xl mx-auto leading-relaxed">
                Answer four deliberate questions about your lifestyle and scent preferences to reveal the NAEZE extrait composed for your presence.
            </p>
        </div>

        <form action="{{ route('quiz.recommend') }}" method="POST" class="space-y-12">
            @csrf

            <!-- Question 01: Hobby -->
            <div>
                <div class="flex items-baseline gap-3 mb-5">
                    <span class="font-mono-num text-xs text-neutral-400">01</span>
                    <h2 class="font-editorial text-2xl sm:text-3xl font-light text-neutral-950">
                        How do you spend your ideal weekend?
                    </h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @php
                        $hobbies = [
                            'Art, Cafés & Quiet Reading' => 'Calm, refined environments with warm ambiance',
                            'City Nightlife & Fine Dining' => 'Evening gatherings, dim lighting, bold presence',
                            'Outdoor Travel & Exploration' => 'Fresh air, spontaneous movement, crisp horizons',
                            'Fitness, Wellness & Minimalism' => 'Clean routines, structured clarity, effortless energy',
                        ];
                    @endphp
                    @foreach($hobbies as $value => $desc)
                        <label class="cursor-pointer block">
                            <input type="radio" name="hobby" value="{{ $value }}" class="peer sr-only" {{ $loop->first ? 'checked' : '' }} required>
                            <div class="h-full border border-neutral-200 bg-white p-6 transition peer-checked:border-neutral-950 peer-checked:bg-neutral-950 peer-checked:text-white hover:border-neutral-400">
                                <span class="block text-sm font-medium tracking-wide">{{ $value }}</span>
                                <span class="mt-1.5 block text-xs text-neutral-500 peer-checked:text-neutral-300">{{ $desc }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Question 02: Profession -->
            <div>
                <div class="flex items-baseline gap-3 mb-5">
                    <span class="font-mono-num text-xs text-neutral-400">02</span>
                    <h2 class="font-editorial text-2xl sm:text-3xl font-light text-neutral-950">
                        Which best describes your daily setting?
                    </h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @php
                        $professions = [
                            'Creative & Design Studio' => 'Expressive, tactile, and unconventional',
                            'Corporate & Executive' => 'Tailored, composed, and commanding',
                            'Campus & Academic' => 'Dynamic, versatile, and approachable',
                            'Entrepreneur & On-the-Move' => 'Adaptive from morning meetings to late dinners',
                        ];
                    @endphp
                    @foreach($professions as $value => $desc)
                        <label class="cursor-pointer block">
                            <input type="radio" name="profession" value="{{ $value }}" class="peer sr-only" {{ $loop->first ? 'checked' : '' }} required>
                            <div class="h-full border border-neutral-200 bg-white p-6 transition peer-checked:border-neutral-950 peer-checked:bg-neutral-950 peer-checked:text-white hover:border-neutral-400">
                                <span class="block text-sm font-medium tracking-wide">{{ $value }}</span>
                                <span class="mt-1.5 block text-xs text-neutral-500 peer-checked:text-neutral-300">{{ $desc }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Question 03: Intensity (Maps directly to 'airy' or 'bold' in QuizController) -->
            <div>
                <div class="flex items-baseline gap-3 mb-5">
                    <span class="font-mono-num text-xs text-neutral-400">03</span>
                    <h2 class="font-editorial text-2xl sm:text-3xl font-light text-neutral-950">
                        What level of scent projection do you prefer?
                    </h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="cursor-pointer block">
                        <input type="radio" name="intensity" value="airy" class="peer sr-only" checked required>
                        <div class="h-full border border-neutral-200 bg-white p-7 transition peer-checked:border-neutral-950 peer-checked:bg-neutral-950 peer-checked:text-white hover:border-neutral-400">
                            <span class="font-mono-num block text-[10px] tracking-[0.18em] uppercase opacity-60">Soft &amp; Translucent</span>
                            <span class="mt-2 block font-editorial text-2xl">Airy &amp; Luminous</span>
                            <span class="mt-2 block text-xs opacity-70 leading-relaxed">
                                Sits close to skin with crisp florals, citrus clarity, and clean cashmere musk.
                            </span>
                        </div>
                    </label>

                    <label class="cursor-pointer block">
                        <input type="radio" name="intensity" value="bold" class="peer sr-only" required>
                        <div class="h-full border border-neutral-200 bg-white p-7 transition peer-checked:border-neutral-950 peer-checked:bg-neutral-950 peer-checked:text-white hover:border-neutral-400">
                            <span class="font-mono-num block text-[10px] tracking-[0.18em] uppercase opacity-60">Deep &amp; Architectural</span>
                            <span class="mt-2 block font-editorial text-2xl">Bold &amp; Intense</span>
                            <span class="mt-2 block text-xs opacity-70 leading-relaxed">
                                Leaves a memorable trail anchored in smoked woods, dark oud, spice, and resinous amber.
                            </span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Question 04: Priority (Maps directly to 'scent' or 'performance' in QuizController) -->
            <div>
                <div class="flex items-baseline gap-3 mb-5">
                    <span class="font-mono-num text-xs text-neutral-400">04</span>
                    <h2 class="font-editorial text-2xl sm:text-3xl font-light text-neutral-950">
                        What matters most when wearing a fragrance?
                    </h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="cursor-pointer block">
                        <input type="radio" name="priority" value="scent" class="peer sr-only" checked required>
                        <div class="h-full border border-neutral-200 bg-white p-6 transition peer-checked:border-neutral-950 peer-checked:bg-neutral-950 peer-checked:text-white hover:border-neutral-400">
                            <span class="block text-sm font-medium tracking-wide">Distinctive Scent Profile</span>
                            <span class="mt-1.5 block text-xs opacity-70">Nuanced note evolution and artistic uniqueness</span>
                        </div>
                    </label>

                    <label class="cursor-pointer block">
                        <input type="radio" name="priority" value="performance" class="peer sr-only" required>
                        <div class="h-full border border-neutral-200 bg-white p-6 transition peer-checked:border-neutral-950 peer-checked:bg-neutral-950 peer-checked:text-white hover:border-neutral-400">
                            <span class="block text-sm font-medium tracking-wide">All-Day Longevity &amp; Sillage</span>
                            <span class="mt-1.5 block text-xs opacity-70">High-oil extrait performance from morning through night</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="border-t border-neutral-200 pt-8 text-center">
                <button type="submit" class="w-full sm:w-auto bg-neutral-950 text-white px-12 py-4 text-xs tracking-[0.2em] uppercase hover:bg-neutral-800 transition">
                    Reveal My Signature Scent &rarr;
                </button>
            </div>
        </form>
    </div>
@endsection