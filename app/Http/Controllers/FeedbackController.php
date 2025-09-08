<?php

// app/Http/Controllers/FeedbackController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
  public function store(Request $request, $productId)
{
   $request->validate([
    'feedback_text' => 'required|string|max:1000',
]);

Feedback::create([
    'user_id' => Auth::id(),
    'product_id' => $productId,
    'feedback' => $request->feedback_text, // This must exist
]);


    return back()->with('success', 'Thank you for your feedback!');
}

}
