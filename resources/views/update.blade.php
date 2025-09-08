<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Product Inventory</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      background-color: #f4f6f9;
      padding: 20px;
    }

    .content-section {
      max-width: 1000px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .content-section h2 {
      font-size: 26px;
      margin-bottom: 10px;
      color: #333;
    }

    .content-section p {
      color: #666;
      margin-bottom: 25px;
    }

    #inventory-table {
      width: 100%;
      border-collapse: collapse;
    }

    #inventory-table thead {
      background-color: #007bff;
      color: white;
    }

    #inventory-table th, #inventory-table td {
      padding: 12px 16px;
      text-align: left;
      border-bottom: 1px solid #e0e0e0;
    }

    #inventory-table tbody tr:hover {
      background-color: #f1f1f1;
    }

    .low-stock {
      color: red;
      font-weight: bold;
    }

    .in-stock {
      color: green;
      font-weight: bold;
    }

    a.edit-btn {
      padding: 6px 12px;
      background-color: #007bff;
      color: white;
      border-radius: 4px;
      text-decoration: none;
      transition: background 0.3s;
    }

    a.edit-btn:hover {
      background-color: #0056b3;
    }

    td[colspan="6"] {
      text-align: center;
      padding: 20px;
      color: #999;
    }
  </style>
</head>
<body>
  <div id="inventory" class="content-section active">
    <h2>Manage Product Inventory</h2>
    <p>This section displays current stock levels. Products with low stock are highlighted.</p>

    <table id="inventory-table">
      <thead>
        <tr>
          <th>Product Name</th>
          <th>SKU</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($products as $product)
          <tr>
            <td>{{ $product->name }}</td>
            <td>SKU-{{ str_pad($product->id, 3, '0', STR_PAD_LEFT) }}</td>
            <td>RS {{ number_format($product->price, 2) }}</td>
            <td>{{ $product->availability_status }}</td>
            <td class="{{ $product->availability_status == 'Low Stock' ? 'low-stock' : 'in-stock' }}">
                {{ $product->availability_status }}
            </td>
           <td>
  <a href="{{ route('admin.products.edit', $product->id) }}" class="edit-btn">Edit</a>

  <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this product?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="edit-btn" style="background-color: #dc3545; margin-left: 6px;">Delete</button>
  </form>
</td>

          </tr>
        @empty
          <tr>
            <td colspan="6">No products found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</body>
</html>
