@php
    $cartCount = 0;
    if(session('cart')) {
        foreach(session('cart') as $item) {
            $cartCount += $item['quantity'];
        }
    }
@endphp

<nav style="background: #111; color: #fff; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-radius: 6px;">
    <div style="font-weight: bold; font-size: 18px; letter-spacing: 1px;">
        <a href="/"><img src="{{ asset('images/naeze/logo2.jpeg') }}" alt="NAEZE PERFUMES" style="height: 40px;"></a>
    </div>
    <div style="display: flex; gap: 20px; align-items: center;">
        <a href="/" style="color: #ccc; text-decoration: none; font-size: 14px; font-weight: bold;">Storefront</a>
        <a href="/quiz" style="color: #ccc; text-decoration: none; font-size: 14px; font-weight: bold;">Scent Quiz</a>
        <a href="/layering-lab" style="color: #ccc; text-decoration: none; font-size: 14px; font-weight: bold;">Layering Lab</a>
        <a href="{{ route('orders.history') }}" style="color: #ccc; text-decoration: none; font-size: 14px; font-weight: bold;">My Orders</a>
        <a href="/cart" style="color: #fff; text-decoration: none; font-size: 14px; font-weight: bold; display: flex; align-items: center; gap: 6px;">
            🛒 
            @if($cartCount > 0)
                <span style="background: #b22222; color: #fff; border-radius: 10px; padding: 1px 7px; font-size: 12px; font-weight: bold;">{{ $cartCount }}</span>
            @endif
        </a>

        @auth
            <span style="color: #aaa; font-size: 13px;">Hi, {{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" style="background: transparent; border: 1px solid #555; color: #ccc; padding: 6px 12px; border-radius: 4px; font-size: 12px; cursor: pointer;">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" style="color: #ffc107; text-decoration: none; font-size: 14px; font-weight: bold;">Login</a>
        @endauth
    </div>
</nav>

