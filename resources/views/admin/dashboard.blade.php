<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: #f5f7fa;
      color: #333;
      display: flex;
      min-height: 100vh;
      overflow-x: hidden;
    }

    .dashboard {
      display: flex;
      width: 100%;
    }

    .sidebar {
      width: 250px;
      background: linear-gradient(135deg, #2f3542, #57606f);
      color: #fff;
      padding: 20px;
      min-height: 100vh;
    }

    .logo h2 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: 600;
    }

    .nav {
      list-style: none;
    }

    .nav .link a {
      display: block;
      padding: 12px 16px;
      margin-bottom: 10px;
      border-radius: 6px;
      color: #f1f1f1;
      text-decoration: none;
      background-color: rgba(255, 255, 255, 0.05);
      transition: 0.3s;
      cursor: pointer;
    }

    .nav .link a:hover {
      background-color: #1e90ff;
      transform: translateX(5px);
    }

    .nav form {
      margin-top: 20px;
    }

    .nav button {
      width: 100%;
      text-align: left;
      padding: 12px 16px;
      background-color: transparent;
      color: #ff6b6b;
      border: none;
      cursor: pointer;
      transition: 0.3s;
    }

    .main-content {
      flex: 1;
      padding: 30px;
      animation: fadeIn 0.5s ease-in-out;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    .content-section {
      display: none;
      animation: fadeIn 0.5s ease-in-out;
    }

    .content-section.active {
      display: block;
    }

    h2 {
      margin-bottom: 20px;
    }

    table {
      width: 150%;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
      border-radius: 8px;
      /* overflow: hidden; */
    }

    th, td {
      padding: 14px 18px;
      text-align: left;
      border-bottom: 1px solid #f0f0f0;
    }

    th {
      background-color: #f8f9fa;
      font-weight: 600;
      color: #333;
    }

    tbody tr:hover {
      background-color: #f1f9ff;
      transition: 0.3s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
      .dashboard {
        flex-direction: column;
      }
      .sidebar {
        width: 100%;
      }
    }
    .table-wrapper {
    overflow-x: auto;
    width: 100%;
}

.table-wrapper table {
    min-width: 1200px; /* or adjust based on how wide your table needs to be */
    border-collapse: collapse;
}
  </style>
</head>
<body>
  <div class="dashboard">
    <!-- Sidebar -->
    <div class="sidebar">
      <div class="logo">
        <h2>Admin</h2>
      </div>
      <ul class="nav">
        <li class="link"><a onclick="showSection('orders')">View Sales Reports</a></li>
        <li class="link">
  <a href="/productsadmin/createbyadmin">Manage Product Listings</a>
</li>
 <li class="link">
  <a href="/admin$update">Manage Product Inventory</a>
</li>
</li>
 <li class="link">
  <a href="/admin/usermanage">Admin User Management</a>
</li>
</li>
 <li class="link">
  <a href="/admin/status">Product Approval</a>
</li>
 <li class="link">
  <a href="/admin/orders/report">Generate Reports</a>
</li>



        <form action="/logout" method="POST" style="margin-top: 20px;">
          @csrf
          <button type="submit">Logout</button>
        </form>
      </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
      <div class="header">
        <h1>Admin Panel</h1>
        <div class="user-profile"><strong>Welcome, Admin</strong></div>
      </div>

      <!-- All Orders Table -->
    <div id="orders" class="content-section active">
  <h2>All Orders</h2>

  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Country</th>
          <th>Street Address</th>
          <th>Town / City</th>
          <th>Postcode / ZIP</th>
          <th>Phone</th>
          <th>Email</th>
          <th>Subtotal</th>
          <th>Delivery</th>
          <th>Discount</th>
          <th>Total</th>
          <th>Payment Method</th>
          <th>Placed At</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($orders as $order)
        <tr>
          <td>{{ $order->id }}</td>
          <td>{{ $order->first_name }}</td>
          <td>{{ $order->last_name }}</td>
          <td>{{ $order->country }}</td>
          <td>{{ $order->street_address }}</td>
          <td>{{ $order->town_city }}</td>
          <td>{{ $order->postcode_zip }}</td>
          <td>{{ $order->phone }}</td>
          <td>{{ $order->email }}</td>
          <td>{{ $order->subtotal }}</td>
          <td>{{ $order->delivery }}</td>
          <td>{{ $order->discount }}</td>
          <td><strong>{{ $order->total }}</strong></td>
          <td>{{ $order->payment_method }}</td>
          <td>{{ $order->created_at ? $order->created_at->format('d-m-Y') : 'N/A' }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="15">No orders found.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

      <!-- Other Sections -->
      <div id="products" class="content-section">
  <h2>Manage Product Listings</h2>

  <!-- Product Form -->
  <form id="product-form" onsubmit="addProduct(event)" style="margin-bottom: 20px;">
    <input type="text" id="product-name" placeholder="Product Name" required style="padding:8px; width:200px; margin-right:10px;">
    <input type="text" id="product-category" placeholder="Category" required style="padding:8px; width:150px; margin-right:10px;">
    <input type="number" id="product-price" placeholder="Price" required style="padding:8px; width:100px; margin-right:10px;">
    <input type="number" id="product-stock" placeholder="Stock" required style="padding:8px; width:100px; margin-right:10px;">
    <button type="submit" style="padding:8px 16px; background-color:#28a745; color:white; border:none; border-radius:4px;">Add</button>
  </form>

  <!-- Product Table -->
  <table id="product-table">
    <thead>
      <tr>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <!-- Products will be added here -->
    </tbody>
  </table>
</div>

     <div id="inventory" class="content-section">
  <h2>Manage Product Inventory</h2>
  <p>This section displays current stock levels. Products with low stock are highlighted.</p>

  <table id="inventory-table">
    <thead>
      <tr>
        <th>Product Name</th>
        <th>SKU</th>
        <th>Stock</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Sunflower Oil 1L</td>
        <td>SKU-001</td>
        <td>15</td>
        <td style="color:green; font-weight:bold;">In Stock</td>
      </tr>
      <tr>
        <td>Cooking Ghee 5KG</td>
        <td>SKU-002</td>
        <td>3</td>
        <td style="color:red; font-weight:bold;">Low Stock</td>
      </tr>
      <tr>
        <td>Wheat Flour 10KG</td>
        <td>SKU-003</td>
        <td>2</td>
        <td style="color:red; font-weight:bold;">Low Stock</td>
      </tr>
      <tr>
        <td>Basmati Rice 5KG</td>
        <td>SKU-004</td>
        <td>8</td>
        <td style="color:green; font-weight:bold;">In Stock</td>
      </tr>
    </tbody>
  </table>
</div>

      <div id="sales" class="content-section">
        <h2>Sales Reports</h2>
        <p>Show sales charts, export options, and filters.</p>
      </div>

      <div id="users" class="content-section">
    <h2>Admin User Management</h2>
    <p>Add or remove admin accounts, roles, permissions.</p>
{{--
    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="color: red;">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table> --}}
</div>


      <div id="approval" class="content-section">
        <h2>Product Approval</h2>
        <p>Approve or reject new product submissions.</p>
      </div>

      <div id="reports" class="content-section">
        <h2>Generate Reports</h2>
        <p>Select filters, types, and generate downloadable reports.</p>
      </div>
    </div>
  </div>

  <script>
    function showSection(id) {
      const sections = document.querySelectorAll('.content-section');
      sections.forEach(section => section.classList.remove('active'));

      const target = document.getElementById(id);
      if (target) target.classList.add('active');
    }
  </script>
</body>
</html>
