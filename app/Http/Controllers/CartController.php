<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
   use Illuminate\Support\Facades\Auth;
use App\Models\Subscription;


class CartController extends Controller
{
    public function add(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);

        $product = Product::findOrFail($productId);

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->main_image_path,
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.show')->with('success', 'Product added to cart!');
    }



public function show()
{
    $cart = session('cart', []);
    $grandTotal = 0;

    foreach ($cart as $item) {
        $grandTotal += $item['price'] * $item['quantity'];
    }

    $deliveryCharge = 250;
    $discountPercent = 0;
    $discountAmount = 0;
    $email = Auth::check() ? Auth::user()->email : null;

    if ($email) {
        $subscription = Subscription::where('email', $email)->first();
        if ($subscription) {
            $plan = $subscription->plan;
            if ($plan === 'basic') {
                $discountPercent = 2.5;
            } elseif ($plan === 'medium') {
                $discountPercent = 5;
            } elseif ($plan === 'pro') {
                $discountPercent = 9;
            }
        }
    }

    $subtotalWithDelivery = $grandTotal + $deliveryCharge;
    $discountAmount = ($subtotalWithDelivery * $discountPercent) / 100;
    $total = $subtotalWithDelivery - $discountAmount;

    session()->put('cart_total', $total);
    session()->put('cart_discount', $discountAmount);
    session()->put('cart_delivery', $deliveryCharge);

    return view('cart', compact('cart', 'grandTotal', 'deliveryCharge', 'discountAmount', 'discountPercent', 'total'));
}


   public function remove($id)
{
    $cart = session()->get('cart', []);
    unset($cart[$id]);
    session()->put('cart', $cart);
    return redirect()->back()->with('success', 'Item removed from cart.');
}

public function update(Request $request, $id)
{
    $cart = session()->get('cart', []);
    if (isset($cart[$id])) {
        $cart[$id]['quantity'] = (int) $request->quantity;
        session()->put('cart', $cart);
    }
    return redirect()->back()->with('success', 'Cart updated.');
}

}
