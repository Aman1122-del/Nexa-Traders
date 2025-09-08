<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f5f7fa;
            padding: 40px;
            color: #333;
        }

        .form-container {
            background: #ffffff;
            max-width: 700px;
            margin: auto;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 600;
            color: #333;
        }

        label {
            font-weight: 500;
            margin-top: 15px;
            display: block;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px 14px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        textarea {
            height: 80px;
            resize: vertical;
        }

        button {
            background-color: #1e90ff;
            color: white;
            border: none;
            padding: 12px 20px;
            margin-top: 25px;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0f75d1;
        }

        .success-message {
            color: green;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h1>Add Product</h1>

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Description:</label>
        <textarea name="description" required></textarea>

        <label>Price:</label>
        <input type="number" step="0.01" name="price" required>

        <label>Category:</label>
        <input type="text" name="category_name" required>

        <label>Use for:</label>
        <input type="text" name="usefor">

        <label>Availability:</label>
        <input type="text" name="availability_status" value="In Stock">

        <label>Provider Price:</label>
        <input type="number" step="0.01" name="provider_price">

        <label>Gov Tax:</label>
        <input type="number" step="0.01" name="gov_tax">

        <label>Cost to Get:</label>
        <input type="number" step="0.01" name="cost_to_get">

        <label>Our Profit:</label>
        <input type="number" step="0.01" name="our_profit">

        <label>Other Charges:</label>
        <input type="number" step="0.01" name="other_charges" value="0">

        <label>Main Image:</label>
        <input type="file" name="main_image">

        <label>Bill Image 1:</label>
        <input type="file" name="bill_image_1">

        <label>Bill Image 2:</label>
        <input type="file" name="bill_image_2">

        <label>Bill Image 3:</label>
        <input type="file" name="bill_image_3">

        <button type="submit">Save Product</button>
    </form>
</div>

</body>
</html>
