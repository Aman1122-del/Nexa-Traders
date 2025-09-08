<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Edit Product</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 20px;
    }

    .main-content {
      max-width: 700px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .main-content h2 {
      font-size: 26px;
      margin-bottom: 20px;
      color: #333;
    }

    label {
      font-weight: 600;
      display: block;
      margin-top: 15px;
      color: #444;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"],
    textarea {
      width: 100%;
      padding: 10px;
      margin-top: 6px;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-sizing: border-box;
      font-size: 15px;
    }

    textarea {
      resize: vertical;
      min-height: 100px;
    }

    button[type="submit"] {
      margin-top: 25px;
      padding: 12px 24px;
      background-color: #28a745;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button[type="submit"]:hover {
      background-color: #218838;
    }
  </style>
</head>
<body>

  <div class="main-content">
    <h2>Edit Product</h2>
@if (session('success'))
  <div style="
    background-color: #d4edda;
    color: #155724;
    padding: 12px 20px;
    border: 1px solid #c3e6cb;
    border-radius: 6px;
    margin-bottom: 20px;
    font-size: 16px;
  ">
    {{ session('success') }}
  </div>
@endif

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <label>Name:</label>
      <input type="text" name="name" value="{{ $product->name }}">

      <label>Description:</label>
      <textarea name="description">{{ $product->description }}</textarea>

      <label>Price:</label>
      <input type="number" step="0.01" name="price" value="{{ $product->price }}">

      <label>Category:</label>
      <input type="text" name="category_name" value="{{ $product->category_name }}">

      <label>Use for:</label>
      <input type="text" name="usefor" value="{{ $product->usefor }}">

      <label>Availability:</label>
      <input type="text" name="availability_status" value="{{ $product->availability_status }}">

      <label>Provider Price:</label>
      <input type="number" step="0.01" name="provider_price" value="{{ $product->provider_price }}">

      <label>Gov Tax:</label>
      <input type="number" step="0.01" name="gov_tax" value="{{ $product->gov_tax }}">

      <label>Cost to Get:</label>
      <input type="number" step="0.01" name="cost_to_get" value="{{ $product->cost_to_get }}">

      <label>Our Profit:</label>
      <input type="number" step="0.01" name="our_profit" value="{{ $product->our_profit }}">

      <label>Other Charges:</label>
      <input type="number" step="0.01" name="other_charges" value="{{ $product->other_charges }}">

      <label>Main Image:</label>
      <input type="file" name="main_image">

      <label>Bill Image 1:</label>
      <input type="file" name="bill_image_1">

      <label>Bill Image 2:</label>
      <input type="file" name="bill_image_2">

      <label>Bill Image 3:</label>
      <input type="file" name="bill_image_3">

      <button type="submit">Update</button>
    </form>
  </div>

</body>
</html>
