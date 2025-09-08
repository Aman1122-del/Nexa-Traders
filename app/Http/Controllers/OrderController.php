<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use App\Models\Subscription;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmed;

use Barryvdh\DomPDF\Facade\Pdf;


class OrderController extends Controller
{
   public function showCheckout()
{
    $cart = session('cart', []);

    if (empty($cart)) {
        return redirect()->route('cart.show')->with('error', 'Your cart is empty.');
    }

    // Calculate grand total from cart items
    $grandTotal = 0;
    foreach ($cart as $item) {
        $grandTotal += $item['price'] * $item['quantity'];
    }

    $deliveryCharge = 250; // fixed or dynamic delivery charge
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

    // Store summary data in session for later use (e.g. store method)
    session()->put('cart_summary', [
        'subtotal' => $grandTotal,
        'delivery' => $deliveryCharge,
        'discount' => $discountAmount,
        'total' => $total,
    ]);

    return view('checkout', [
        'cart' => $cart,
        'subtotal' => $grandTotal,
        'delivery' => $deliveryCharge,
        'discount' => $discountAmount,
        'total' => $total,
        'discountPercent' => $discountPercent,
    ]);
}


    public function store(Request $request)
    {


        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.show')->with('error', 'Your cart is empty.');
        }

        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'streetaddress' => 'required|string|max:255',
            'apartment' => 'nullable|string|max:255',
            'towncity' => 'required|string|max:255',
            'postcodezip' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
            'emailaddress' => 'required|email|max:255',
            'payment_method' => 'required|string',
        ]);

        $userId = Auth::id();

        $summary = session('cart_summary', [
            'subtotal' => 0,
            'delivery' => 0,
            'discount' => 0,
            'total' => 0,
        ]);

        $subtotal = $summary['subtotal'];
        $delivery = $summary['delivery'];
        $discount = $summary['discount'];
        $total = $summary['total'];

        $order = Order::create([
            'user_id' => $userId,
            'first_name' => $request->firstname,
            'last_name' => $request->lastname,
            'country' => $request->country,
            'street_address' => $request->streetaddress,
            'apartment' => $request->apartment,
            'town_city' => $request->towncity,
            'postcode_zip' => $request->postcodezip,
            'phone' => $request->phone,
            'email' => $request->emailaddress,
            'subtotal' => $subtotal,
            'delivery' => $delivery,
            'discount' => $discount,
            'total' => $total,
            'payment_method' => $request->payment_method,
        ]);

        // Fix here: get product_id from inside $item
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                // <- corrected
                'product_name' => $item['name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        session()->forget('cart');

        return redirect()->route('order.success')->with('success', 'Order placed successfully!');
    }

public function showReportForm()
{
    return view('admin.orders-report');
}

public function downloadOrderReport(Request $request)
{
    $start = $request->input('start_date');
    $end = $request->input('end_date');

    $orders = Order::whereBetween('created_at', [$start, $end])->get();

    $pdf = Pdf::loadView('admin.pdf.orders', compact('orders', 'start', 'end'));
    return $pdf->download("orders_report_{$start}_to_{$end}.pdf");
}

public function confirmOrder()
{
    $order = Order::latest()->where('user_id', Auth::id())->first();

    if (!$order) {
        return redirect()->route('cart.show')->with('error', 'No order found to confirm.');
    }

    $orderItems = OrderItem::where('order_id', $order->id)->get();

    $emailData = [
        'order' => $order,
        'items' => $orderItems,
    ];

    // Send email to owner
    Mail::to('amanullah5498284@gmail.com')->send(new OrderConfirmed($emailData));

    // Mark confirmation in session


    return redirect()->back()->with('success', 'Order confirmed and email sent to the owner!');
}


}
