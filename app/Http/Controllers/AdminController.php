<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class AdminController extends Controller
{
    // Display the admin dashboard with all orders
    public function showDashboard()
    {
        $orders = Order::all(); // Fetch all orders from the database
        return view('admin.dashboard', compact('orders')); // Pass orders to the view
    }
}
