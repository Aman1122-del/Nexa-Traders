<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Approval Dashboard</title>
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #e0e0e0;
            text-align: left;
        }

        th {
            background-color: #f8f9fa;
            color: #333;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .approve-btn {
            background-color: #3498db;
            color: white;
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .approve-btn:hover {
            background-color: #2980b9;
        }

        .approved-label {
            color: #27ae60;
            font-weight: bold;
        }

        .fade-success {
            animation: fadeOut 1.5s ease forwards;
        }

        @keyframes fadeOut {
            0% { background-color: #2ecc71; color: white; }
            100% { background-color: transparent; color: inherit; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Product Approval Dashboard</h2>

        @if(session('success'))
            <div style="color: green; text-align:center; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Availability</th>
                    <th>Approval Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr id="product-row-{{ $product->id }}">
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->category_name }}</td>
                    <td>{{ $product->availability_status }}</td>
                    <td id="status-{{ $product->id }}">
                        {{ $product->approval->status ?? 'pending' }}
                    </td>
                    <td>
                        @if(($product->approval->status ?? 'pending') === 'pending')
                            <button class="approve-btn" onclick="approveProduct({{ $product->id }})">Approve</button>

                            <form id="approve-form-{{ $product->id }}" action="{{ route('admin.products.approve', $product->id) }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        @else
                            <span class="approved-label">Approved</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
        function approveProduct(productId) {
            const form = document.getElementById(`approve-form-${productId}`);

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
            })
            .then(response => {
                if (response.ok) {
                    // Update status without reload
                    document.getElementById(`status-${productId}`).innerText = 'approved';
                    const row = document.getElementById(`product-row-${productId}`);
                    const cell = row.querySelector('td:last-child');
                    cell.innerHTML = `<span class="approved-label fade-success">Approved</span>`;
                } else {
                    alert('Approval failed.');
                }
            })
            .catch(error => {
                console.error('Error approving product:', error);
                alert('An error occurred.');
            });
        }
    </script>
</body>
</html>
