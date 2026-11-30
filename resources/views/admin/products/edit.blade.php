@extends('layouts.app')

@section('title', 'Edit Perfume — NAEZE Admin')

@section('content')
<div class="mx-auto max-w-2xl px-5 py-14">
    <div class="border-b border-neutral-200 pb-6 mb-8 flex items-end justify-between">
        <div>
            <p class="text-[11px] tracking-[0.18em] text-neutral-500 uppercase">Owner Console</p>
            <h1 class="mt-2 font-editorial text-4xl font-light text-neutral-950">Edit {{ $product->name }}</h1>
        </div>
        <a href="{{ route('admin.products.index') }}" class="text-xs tracking-[0.14em] uppercase underline underline-offset-4">
            &larr; Back to Inventory
        </a>
    </div>

    @if($errors->any())
        <div class="mb-6 border border-red-300 bg-red-50 p-4 text-xs text-red-800">
            <ul class="list-disc pl-4 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="border border-neutral-200 bg-white p-8 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-[11px] tracking-[0.14em] text-neutral-600 uppercase mb-2">Perfume Name</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                   class="w-full border border-neutral-300 px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-[11px] tracking-[0.14em] text-neutral-600 uppercase mb-2">Category</label>
                <select name="gender_category" class="w-full border border-neutral-300 px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
                    @foreach(['Men', 'Women', 'Unisex'] as $cat)
                        <option value="{{ $cat }}" {{ old('gender_category', $product->gender_category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] tracking-[0.14em] text-neutral-600 uppercase mb-2">Price (RM)</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required
                       class="font-mono-num w-full border border-neutral-300 px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
            </div>

            <div>
                <label class="block text-[11px] tracking-[0.14em] text-neutral-600 uppercase mb-2">Stock Qty</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required
                       class="font-mono-num w-full border border-neutral-300 px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block text-[11px] tracking-[0.14em] text-neutral-600 uppercase mb-2">Description &amp; Notes</label>
            <textarea name="description" rows="3"
                      class="w-full border border-neutral-300 px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 border-t border-neutral-200 pt-6">
            <div>
                <label class="block text-[11px] tracking-[0.14em] text-neutral-600 uppercase mb-2">
                    1. Main Bottle Photo (Default)
                </label>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Current bottle" class="mb-3 h-28 w-24 object-cover border border-neutral-200">
                @endif
                <input type="file" name="image" accept="image/*" class="w-full text-xs text-neutral-600">
            </div>

            <div>
                <label class="block text-[11px] tracking-[0.14em] text-neutral-600 uppercase mb-2">
                    2. Hover Lifestyle Photo (On Mouse Hover)
                </label>
                @if($product->hover_image)
                    <img src="{{ asset('storage/' . $product->hover_image) }}" alt="Current hover" class="mb-3 h-28 w-24 object-cover border border-neutral-200">
                @endif
                <input type="file" name="hover_image" accept="image/*" class="w-full text-xs text-neutral-600">
            </div>
        </div>

        <button type="submit" class="w-full bg-neutral-950 py-4 text-xs tracking-[0.18em] text-white uppercase hover:bg-neutral-800 transition">
            Save Perfume Changes
        </button>
    </form>
</div>
@endsection