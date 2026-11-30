<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NAEZE — Luxury Monochrome Fragrance House')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/naeze/logo1.jpeg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/naeze/logo1.jpeg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,400&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        html {
            scroll-behavior: smooth;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #ffffff;
            color: #0a0a0a;
        }
        h1, h2, h3, .font-editorial {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }
        .font-mono-num {
            font-family: 'JetBrains Mono', monospace;
            font-variant-numeric: tabular-nums;
        }
    </style>
</head>
<body class="bg-white text-neutral-950 antialiased selection:bg-neutral-950 selection:text-white min-h-screen flex flex-col">

    <!-- Top Announcement Bar -->
    <div class="bg-neutral-950 text-neutral-200 text-center py-2 px-4 text-[11px] tracking-[0.14em] uppercase">
        Complimentary shipping across Malaysia on orders above RM 150
    </div>

    <!-- Sticky Monochrome Navbar -->
    <header class="sticky top-0 z-40 border-b border-neutral-200 bg-white/95 backdrop-blur-sm">
        <div class="mx-auto flex h-16 max-w-[1440px] items-center justify-between px-5 sm:px-8 lg:px-12">
            <!-- Brand Wordmark -->
            <a href="{{ url('/') }}" class="font-editorial text-2xl font-medium tracking-[0.26em] text-neutral-950">
                NAEZE
            </a>
        @if(auth()->check() && auth()->user()->role === 'admin')
    <a href="{{ route('admin.dashboard') }}"
       class="border border-neutral-950 bg-neutral-950 px-3.5 py-1.5 text-[10px] tracking-[0.16em] text-white uppercase hover:bg-neutral-800 transition">
        Admin Dashboard
    </a>
@endif
            <!-- Center Navigation -->
            <nav class="hidden md:flex items-center gap-8 text-xs tracking-[0.14em] uppercase text-neutral-600">
                <a href="{{ url('/') }}" class="hover:text-neutral-950 transition {{ request()->is('/') ? 'text-neutral-950 font-semibold' : '' }}">Home</a>
                <a href="{{ url('/#collection') }}" class="hover:text-neutral-950 transition">Shop</a>
                <a href="{{ url('/quiz') }}" class="hover:text-neutral-950 transition {{ request()->is('quiz*') ? 'text-neutral-950 font-semibold' : '' }}">Discover</a>
                <a href="{{ url('/layering-lab') }}" class="hover:text-neutral-950 transition {{ request()->is('layering-lab*') ? 'text-neutral-950 font-semibold' : '' }}">Layering Lab</a>
                @auth
                    <a href="{{ route('orders.history') }}" class="hover:text-neutral-950 transition {{ request()->is('my-orders*') ? 'text-neutral-950 font-semibold' : '' }}">My Orders</a>
                @endauth
            </nav>

            <!-- Right Controls -->
            @php
                $cartCount = collect(session('cart', []))->sum('quantity');
            @endphp
            <div class="flex items-center gap-5 text-xs tracking-[0.12em] uppercase">
                <a href="{{ route('cart.index') }}" class="relative flex items-center gap-1.5 text-neutral-800 hover:text-neutral-950">
                    <span>Bag</span>
                    <span class="font-mono-num inline-flex h-5 min-w-[20px] items-center justify-center bg-neutral-950 px-1.5 text-[10px] text-white">
                        {{ $cartCount }}
                    </span>
                </a>

                @auth
                    <span class="hidden sm:inline text-neutral-400 normal-case tracking-normal">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="border border-neutral-300 px-3 py-1.5 text-[11px] hover:border-neutral-950 hover:bg-neutral-950 hover:text-white transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-neutral-700 hover:text-neutral-950">Sign In</a>
                    <a href="{{ route('register') }}" class="bg-neutral-950 text-white px-4 py-2 text-[11px] hover:bg-neutral-800 transition">Register</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="mx-auto w-full max-w-[1440px] px-5 sm:px-8 lg:px-12 pt-5">
            <div class="border border-neutral-900 bg-neutral-50 px-5 py-3 text-xs tracking-wide text-neutral-900">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="mx-auto w-full max-w-[1440px] px-5 sm:px-8 lg:px-12 pt-5">
            <div class="border border-red-300 bg-red-50 px-5 py-3 text-xs tracking-wide text-red-800">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Main Page Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Minimalist Editorial Footer -->
    <footer class="border-t border-neutral-200 bg-white text-neutral-900 mt-20">
        <div class="mx-auto max-w-[1440px] px-5 py-16 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 gap-12 md:grid-cols-12">
                <div class="md:col-span-5">
                    <a href="{{ url('/') }}" class="font-editorial text-3xl font-medium tracking-[0.26em] text-neutral-950">NAEZE</a>
                    <p class="mt-4 max-w-xs text-xs leading-relaxed text-neutral-600">
                        Contemporary monochrome fragrance house. Small-batch extrait de parfums composed for deliberate wear and personal layering.
                    </p>
                </div>
                <div class="md:col-span-3">
                    <h3 class="text-[11px] font-medium tracking-[0.16em] text-neutral-400 uppercase font-sans">House</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-neutral-700">
                        <li><a href="{{ url('/#collection') }}" class="hover:text-neutral-950">Shop Collection</a></li>
                        <li><a href="{{ url('/quiz') }}" class="hover:text-neutral-950">Fragrance Personality Quiz</a></li>
                        <li><a href="{{ url('/layering-lab') }}" class="hover:text-neutral-950">Layering Lab</a></li>
                    </ul>
                </div>
                <div class="md:col-span-4">
                    <h3 class="text-[11px] font-medium tracking-[0.16em] text-neutral-400 uppercase font-sans">Client Care</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-neutral-700">
                        <li><a href="{{ route('orders.history') }}" class="hover:text-neutral-950">My Order History</a></li>
                        <li><a href="{{ route('cart.index') }}" class="hover:text-neutral-950">Shopping Bag</a></li>
                        <li class="text-xs text-neutral-400 pt-2">concierge@naeze.com · Malaysia</li>
                    </ul>
                </div>
            </div>
            <div class="mt-14 border-t border-neutral-100 pt-6 flex flex-col sm:flex-row justify-between text-[11px] tracking-[0.12em] text-neutral-400 uppercase">
                <span>&copy; {{ date('Y') }} NAEZE Perfumes. All rights reserved.</span>
                <span>Small-Batch Extrait de Parfum</span>
            </div>
        </div>
    </footer>

</body>
</html>