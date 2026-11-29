@extends('layouts.app')

@section('title', 'Sign In — NAEZE Perfumes')

@section('content')
    <div class="mx-auto max-w-md px-5 py-20">
        <div class="text-center mb-10">
            <p class="text-[11px] tracking-[0.18em] text-neutral-500 uppercase">Client &amp; Owner Access</p>
            <h1 class="mt-2 font-editorial text-4xl font-light text-neutral-950">Sign In</h1>
        </div>

        @if($errors->any())
            <div class="mb-6 border border-red-300 bg-red-50 px-4 py-3 text-xs text-red-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="border border-neutral-200 bg-white p-8 space-y-6">
            @csrf

            <div>
                <label class="block text-[11px] tracking-[0.14em] text-neutral-600 uppercase mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full border border-neutral-300 px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
            </div>

            <div>
                <label class="block text-[11px] tracking-[0.14em] text-neutral-600 uppercase mb-2">Password</label>
                <input type="password" name="password" required
                       class="w-full border border-neutral-300 px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
            </div>

            <button type="submit" class="w-full bg-neutral-950 py-3.5 text-xs tracking-[0.18em] text-white uppercase hover:bg-neutral-800 transition">
                Sign In
            </button>

            <p class="text-center text-xs text-neutral-500 pt-2">
                New to NAEZE?
                <a href="{{ route('register') }}" class="text-neutral-950 underline underline-offset-4">Create an account</a>
            </p>
        </form>
    </div>
@endsection