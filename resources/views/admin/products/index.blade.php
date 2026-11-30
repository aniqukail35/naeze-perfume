@extends('layouts.app')

@section('title', 'Perfume Inventory — NAEZE Admin')

@section('content')
<div class="mx-auto max-w-[1440px] px-5 py-14 sm:px-8 lg:px-12">
    <div class="border-b border-neutral-200 pb-6 mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <p class="text-[11px] tracking-[0.18em] text-neutral-500 uppercase">Owner Console</p>
            <h1 class="mt-2 font-editorial text-4xl sm:text-5xl font-light text-neutral-950">Perfume Inventory</h1>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.dashboard') }}" class="border border-neutral-300 px-5 py-3 text-xs tracking-[0.14em] uppercase hover:border-neutral-950 transition">
                Dashboard
            </a>
            <a href="{{ route('admin.products.create') }}" class="bg-neutral-950 text-white px-6 py-3 text-xs tracking-[0.16em] uppercase hover:bg-neutral-800 transition">
                + Add New Perfume
            </a>
        </div>
    </div>

    <div class="overflow-x-auto border border-neutral-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-neutral-200 bg-stone-50 text-[10px] tracking-[0.16em] text-neutral-500 uppercase">
                <tr>
                    <th class="px-5 py-4">1. Default Photo</th>
                    <th class="px-5 py-4">2. Hover Photo</th>
                    <th class="px-5 py-4">Perfume</th>
                    <th class="px-5 py-4">Category</th>
                    <th class="px-5 py-4">Price</th>
                    <th class="px-5 py-4">Stock</th>
                    <th class="px-5 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200">
                @forelse($products as $product)
                    @php
                        $img1 = !empty($product->image)
                            ? (\Illuminate\Support\Str::startsWith($product->image, ['http', 'images/', '/']) ? asset($product->image) : asset('storage/' . $product->image))
                            : null;
                        $img2 = !empty($product->hover_image)
                            ? (\Illuminate\Support\Str::startsWith($product->hover_image, ['http', 'images/', '/']) ? asset($product->hover_image) : asset('storage/' . $product->hover_image))
                            : null;
                    @endphp
                    <tr class="hover:bg-stone-50/60">
                        <td class="px-5 py-4">
                            @if($img1)
                                <img src="{{ $img1 }}" alt="{{ $product->name }}" class="h-16 w-12 object-cover border border-neutral-200">
                            @else
                                <span class="text-[11px] text-neutral-400">Fallback</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            @if($img2)
                                <img src="{{ $img2 }}" alt="{{ $product->name }} hover" class="h-16 w-12 object-cover border border-neutral-200">
                            @else
                                <span class="text-[11px] text-neutral-400">Fallback</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 font-editorial text-xl text-neutral-950">{{ $product->name }}</td>
                        <td class="px-5 py-4 text-xs uppercase tracking-wider text-neutral-600">{{ $product->gender_category }}</td>
                        <td class="px-5 py-4 font-mono-num text-xs">RM {{ number_format($product->price, 2) }}</td>
                        <td class="px-5 py-4 font-mono-num text-xs {{ $product->stock <= 5 ? 'text-red-700 font-semibold' : 'text-neutral-800' }}">
                            {{ $product->stock }}
                        </td>
                        <td class="px-5 py-4 text-right space-x-3 text-xs uppercase tracking-wider">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="underline underline-offset-4 hover:text-neutral-600">
                                Edit
                            </a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete {{ $product->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-700 hover:underline underline-offset-4">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center text-xs text-neutral-500">
                            No perfumes yet. Click "+ Add New Perfume" to create your first product.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
</div>
@endsection