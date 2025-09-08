<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
             'usefor' => 'nullable|string',
            'price' => 'required|numeric',
            'category_name' => 'nullable|string',
            'availability_status' => 'nullable|string',
            'provider_price' => 'nullable|numeric',
            'gov_tax' => 'nullable|numeric',
            'cost_to_get' => 'nullable|numeric',
            'our_profit' => 'nullable|numeric',
            'other_charges' => 'nullable|numeric',
        ]);

        $product = new Product();
        $product->fill($validated);

        // Main Product Image Upload
        if ($request->hasFile("main_image")) {
            $file = $request->main_image;
            $imageName = rand() . "." . $file->getClientOriginalExtension();
            $path = public_path("images/product");
            $file->move($path, $imageName);
            $product->main_image_path = "images/product/" . $imageName;
        }

        // Bill Image 1
        if ($request->hasFile("bill_image_1")) {
            $file = $request->bill_image_1;
            $imageName = rand() . "." . $file->getClientOriginalExtension();
            $path = public_path("images/bills");
            $file->move($path, $imageName);
            $product->bill_image_1_path = "images/bills/" . $imageName;
        }

        // Bill Image 2
        if ($request->hasFile("bill_image_2")) {
            $file = $request->bill_image_2;
            $imageName = rand() . "." . $file->getClientOriginalExtension();
            $path = public_path("images/bills");
            $file->move($path, $imageName);
            $product->bill_image_2_path = "images/bills/" . $imageName;
        }

        // Bill Image 3
        if ($request->hasFile("bill_image_3")) {
            $file = $request->bill_image_3;
            $imageName = rand() . "." . $file->getClientOriginalExtension();
            $path = public_path("images/bills");
            $file->move($path, $imageName);
            $product->bill_image_3_path = "images/bills/" . $imageName;
        }

        $product->save();

        return redirect()->back()->with('success', 'Product saved successfully!');
    }


  public function showAllProducts()
{
    $topProducts = Product::where('usefor', 'top')->get();
    $products = Product::all();

    return view('product', compact('topProducts', 'products'));
}
public function show($id)
{
    $product = Product::findOrFail($id);

    return view('singleproduct', compact('product'));
}
  public function homeproducts()
{
    $topProducts = Product::where('usefor', 'top')->get();


    return view('index', compact('topProducts'));
}
public function inventoryView()
{
    $products = Product::all(); // Fetch all products
    return view('update', compact('products'));
}
public function edit($id)
{
    $product = Product::findOrFail($id);
    return view('admin.edit_product', compact('product'));
}
public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric',
        'category_name' => 'required|string',
        'availability_status' => 'required|string',
        'usefor' => 'nullable|string',
        'provider_price' => 'nullable|numeric',
        'gov_tax' => 'nullable|numeric',
        'cost_to_get' => 'nullable|numeric',
        'our_profit' => 'nullable|numeric',
        'other_charges' => 'nullable|numeric',
    ]);

    $product->update($request->only([
        'name', 'description', 'price', 'category_name', 'availability_status',
        'usefor', 'provider_price', 'gov_tax', 'cost_to_get', 'our_profit', 'other_charges'
    ]));

    return redirect()->back()->with('success', 'Product updated successfully!');

}
public function destroy($id)
{
    $product = Product::findOrFail($id);

    // Optionally delete associated image files:
    if ($product->main_image_path) {
        \Storage::delete($product->main_image_path);
    }

    $product->delete();

    return redirect()->back()->with('success', 'Product deleted successfully.');
}

 public function search(Request $request)
{
    $query = $request->input('query');

    $products = Product::query()
        ->where('name', 'like', "%{$query}%")
        ->orWhere('description', 'like', "%{$query}%")
        ->orWhere('category_name', 'like', "%{$query}%")
        ->get();

    return view('search-results', compact('products', 'query'));
}

}
