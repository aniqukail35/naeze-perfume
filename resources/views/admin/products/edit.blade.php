<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Perfume — Naeze Perfumes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen py-10 px-4">

    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-xl font-bold text-gray-900">Edit Perfume: {{ $product->name }}</h1>
            <a href="{{ route('admin.products.index') }}" class="text-sm text-gray-500 hover:text-gray-900">&larr; Back to Inventory</a>
        </div>

        @if($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Perfume Name</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full border border-gray-300 rounded-lg px-3.5 py-2 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select name="gender_category" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                        @foreach(['Men', 'Women', 'Unisex'] as $cat)
                            <option value="{{ $cat }}" {{ old('gender_category', $product->gender_category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price (RM)</label>
                    <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stock Quantity</label>
                    <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3.5 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Scent Notes &amp; Description</label>
                <textarea name="description" rows="4"
                          class="w-full border border-gray-300 rounded-lg px-3.5 py-2 text-sm">{{ old('description', $product->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Replace Bottle Image (leave blank to keep current)</label>
                @if($product->image)
                    @php
                        $imgSrc = \Illuminate\Support\Str::startsWith($product->image, ['http', 'images/', '/'])
                            ? asset($product->image)
                            : asset('storage/' . $product->image);
                    @endphp
                    <img src="{{ $imgSrc }}" alt="{{ $product->name }}" class="w-20 h-20 object-cover rounded-md border mb-3">
                @endif
                <input type="file" name="image" accept="image/*"
                       class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-gray-900 file:text-white hover:file:bg-gray-700">
            </div>

            <div class="pt-2 flex justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2 text-sm text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-5 py-2 text-sm font-semibold text-white bg-gray-900 hover:bg-gray-700 rounded-lg">
                    Update Perfume
                </button>
            </div>
        </form>
    </div>

</body>
</html>