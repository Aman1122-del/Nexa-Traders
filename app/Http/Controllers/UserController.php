<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;


class UserController extends Controller
{
   public function index()
{
    $users = User::all();
    return view('admin.usermanage', compact('users')); // Correct view
}


    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.usermanage')->with('success', 'User deleted successfully');
    }
    public function approve($id)
{
    $product = Product::findOrFail($id);

    $approval = \App\Models\ProductApproval::updateOrCreate(
        ['product_id' => $product->id],
        ['status' => 'approved']
    );

    return redirect()->back()->with('success', 'Product approved successfully.');
}


public function statusView()
{
    $products = Product::with('approval')->get();

    return view('admin.status', compact('products'));
}

}

