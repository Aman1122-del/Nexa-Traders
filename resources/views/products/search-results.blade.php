<!DOCTYPE html>
<html>
<head>
    <title>Search Products</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .product-item {
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #fff;
            margin-bottom: 20px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .product-item:hover {
            transform: translateY(-5px);
        }
        .search-bar {
            margin: 30px auto;
            max-width: 500px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container">

    <div class="search-bar text-center">
        <form action="{{ route('products.search') }}" method="GET" class="d-flex">
            <input type="text" name="query" class="form-control me-2" value="{{ $query ?? '' }}" placeholder="Search by name, category, or description..." required>
            <button class="btn btn-primary" type="submit"><i class="fa fa-search me-1"></i> Search</button>
        </form>
    </div>

    @if(isset($products) && $products->count())
        <div class="row">
            @foreach($products as $product)
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="product-item">
                        <div class="position-relative bg-light overflow-hidden">
                            <img class="img-fluid w-100" src="{{ asset($product->main_image_path) }}" alt="{{ $product->name }}">
                        </div>
                        <div class="text-center p-4">
                            <a class="d-block h5 mb-2" href="#">{{ $product->name }}</a>
                            <span class="text-primary me-1">RS {{ number_format($product->price, 2) }}</span>
                        </div>
                        <div class="d-flex border-top">
                            <small class="w-100 text-center py-2">
                                <a class="text-body" href="{{ route('product.show', $product->id) }}">
                                    <i class="fa fa-eye text-primary me-2"></i>View detail
                                </a>
                            </small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @elseif(isset($query))
        <div class="text-center mt-5">
            <h4>No products found for "<strong>{{ $query }}</strong>"</h4>
        </div>
    @endif
</div>

</body>
</html>
