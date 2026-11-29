<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, $id)
{
    $product = Product::findOrFail($id);
    $cart = session()->get('cart', []);

    if(isset($cart[$id])) {
        $cart[$id]['quantity']++;
    } else {
        $cart[$id] = [
            "name" => $product->name,
            "price" => $product->price,
            "quantity" => 1,
            "gender_category" => $product->gender_category
        ];
    }

    session()->put('cart', $cart);
    session()->save();

    return redirect()->back()->with('success', 'Successfully added ' . $product->name . ' to your cart!');
}

   public function remove($id)
{
    $cart = session()->get('cart');

    if(isset($cart[$id])) {
        $itemName = $cart[$id]['name'];
        unset($cart[$id]);
        session()->put('cart', $cart);
        session()->save();

        return redirect()->route('cart.index');
    }

    return redirect()->route('cart.index');
}
    public function checkout()
{
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Please sign in to complete your order.');
    }

    $cart = session()->get('cart', []);
    if (empty($cart)) {
        return redirect()->route('cart.index')->with('error', 'Your shopping bag is empty.');
    }

    try {
        DB::transaction(function () use ($cart) {
            $total = 0;
            $resolvedItems = [];

            foreach ($cart as $id => $item) {
                $product = Product::where('id', $id)->lockForUpdate()->first();
                if (!$product) {
                    throw new \Exception("Product '{$item['name']}' is no longer available.");
                }
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Only {$product->stock} bottle(s) left for {$product->name}.");
                }

                $total += $product->price * $item['quantity'];
                $resolvedItems[] = [
                    'product'  => $product,
                    'quantity' => $item['quantity'],
                ];
            }

            $order = Order::create([
                'user_id'      => Auth::id(),
                'total_amount' => $total,
                'status'       => 'Pending',
            ]);

            foreach ($resolvedItems as $entry) {
                $product = $entry['product'];
                $qty = $entry['quantity'];

                OrderItem::create([
                    'order_id'        => $order->id,
                    'product_id'      => $product->id,
                    'product_name'    => $product->name,
                    'gender_category' => $product->gender_category ?? 'Unisex',
                    'price'           => $product->price,
                    'quantity'        => $qty,
                ]);

                $product->decrement('stock', $qty);
            }
        });

        session()->forget('cart');

        return redirect()
            ->route('orders.history')
            ->with('success', 'Thank you! Your NAEZE order has been confirmed.');
    } catch (\Exception $e) {
        return redirect()->route('cart.index')->with('error', $e->getMessage());
    }
}
    public function update(Request $request, $id)
{
    $cart = session()->get('cart', []);

    if(isset($cart[$id])) {
        $action = $request->input('action');

        if($action === 'increase') {
            $cart[$id]['quantity']++;
        } elseif($action === 'decrease') {
            $cart[$id]['quantity']--;
            // If quantity drops to 0 or below, remove the item entirely
            if($cart[$id]['quantity'] <= 0) {
                unset($cart[$id]);
            }
        }

        session()->put('cart', $cart);
        session()->save();
    }

    return redirect()->route('cart.index');
}
}