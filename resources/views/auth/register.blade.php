@extends('layouts.app')

@section('title', 'Create Account — NAEZE Perfumes')

@section('content')
    <div class="mx-auto max-w-md px-5 py-20">
        <div class="text-center mb-10">
            <p class="text-[11px] tracking-[0.18em] text-neutral-500 uppercase">Join The House</p>
            <h1 class="mt-2 font-editorial text-4xl font-light text-neutral-950">Create Account</h1>
        </div>

        @if($errors->any())
            <div class="mb-6 border border-red-300 bg-red-50 px-4 py-3 text-xs text-red-800">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="border border-neutral-200 bg-white p-8 space-y-5">
            @csrf

            <div>
                <label class="block text-[11px] tracking-[0.14em] text-neutral-600 uppercase mb-2">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full border border-neutral-300 px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
            </div>

            <div>
                <label class="block text-[11px] tracking-[0.14em] text-neutral-600 uppercase mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full border border-neutral-300 px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
            </div>

            <div>
                <label class="block text-[11px] tracking-[0.14em] text-neutral-600 uppercase mb-2">Password</label>
                <input type="password" name="password" required
                       class="w-full border border-neutral-300 px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
            </div>

            <div>
                <label class="block text-[11px] tracking-[0.14em] text-neutral-600 uppercase mb-2">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                       class="w-full border border-neutral-300 px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
            </div>

            <button type="submit" class="w-full bg-neutral-950 py-3.5 text-xs tracking-[0.18em] text-white uppercase hover:bg-neutral-800 transition">
                Create Account
            </button>

            <p class="text-center text-xs text-neutral-500 pt-2">
                Already have an account?
                <a href="{{ route('login') }}" class="text-neutral-950 underline underline-offset-4">Sign in</a>
            </p>
        </form>
    </div>
@endsection