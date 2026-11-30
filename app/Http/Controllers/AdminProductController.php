<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'gender_category' => 'required|in:Men,Women,Unisex',
            'price'           => 'required|numeric|min:0',
            'stock'           => 'required|integer|min:0',
            'description'     => 'nullable|string',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hover_image'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        if ($request->hasFile('hover_image')) {
            $validated['hover_image'] = $request->file('hover_image')->store('products', 'public');
        }

        Product::create($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'New perfume added successfully.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'gender_category' => 'required|in:Men,Women,Unisex',
            'price'           => 'required|numeric|min:0',
            'stock'           => 'required|integer|min:0',
            'description'     => 'nullable|string',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hover_image'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        if ($request->hasFile('hover_image')) {
            if ($product->hover_image && Storage::disk('public')->exists($product->hover_image)) {
                Storage::disk('public')->delete($product->hover_image);
            }
            $validated['hover_image'] = $request->file('hover_image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Perfume '{$product->name}' updated successfully.");
    }

    public function destroy(Product $product)
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        if ($product->hover_image && Storage::disk('public')->exists($product->hover_image)) {
            Storage::disk('public')->delete($product->hover_image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Perfume deleted successfully.');
    }
}