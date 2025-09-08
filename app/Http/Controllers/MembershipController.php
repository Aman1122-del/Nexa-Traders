<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;

class MembershipController extends Controller
{
    public function showForm(Request $request)
    {
        $plan = $request->query('plan');  // e.g., 'basic', 'medium', 'pro'

        $plans = [
            'basic' => [
                'name' => 'Basic Plan',
                'price' => 'RS 2,000 / 2 Month',
                'description' => 'View cost price, Basic discounts, No early access',
            ],
            'medium' => [
                'name' => 'Medium Plan',
                'price' => 'RS 3,500 / 2 Month',
                'description' => 'All Basic Features, 5% Discount, Early Access',
            ],
            'pro' => [
                'name' => 'Pro Plan',
                'price' => 'RS 5,000 / 2 Month',
                'description' => 'All Medium Features, 9% Discount, Personalized Offers',
            ],
        ];

        if (!array_key_exists($plan, $plans)) {
            return redirect('/membership')->with('error', 'Invalid plan selected.');
        }

        $selectedPlan = $plans[$plan];

        return view('joinmembership', compact('plan', 'selectedPlan'));
    }

    public function processSubscription(Request $request)
{
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'plan' => 'required|string',
        'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',  // ✅ image validation
    ]);

    $userId = Auth::check() ? Auth::id() : null;

    // Handle image upload
    if ($request->hasFile('payment_proof')) {
        $image = $request->file('payment_proof');
        $imageName = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('uploads/payment_proofs'), $imageName);
    }

    Subscription::create([
        'user_id' => $userId,
        'name' => $request->input('name'),
        'email' => $request->input('email'),
        'plan' => $request->input('plan'),
        'payment_proof' => $imageName ?? null,  // ✅ save filename
        'status' => 'active',
        'subscribed_at' => now(),
    ]);

    return redirect('/membership')->with('success', 'You have successfully subscribed!<br>Note: You will receive a confirmation email shortly after we verify your payment.');

}
// asset('uploads/payment_proofs/' . $subscription->payment_proof)

}
