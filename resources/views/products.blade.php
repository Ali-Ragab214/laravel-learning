<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2 class="mb-4">Products</h2>

    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Add Product</a>

    <div class="row">
        @foreach ($products as $product)
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm">

                    <img src="{{ $product['image'] }}"
                         class="card-img-top"
                         style="height:200px; object-fit:cover;">

                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title">{{ $product['name'] }}</h5>

                        <p class="text-muted">{{ $product['category'] }}</p>

                        <p>{{ $product['description'] }}</p>

                        <strong class="text-success mb-2">
                            ${{ $product['price'] }}
                        </strong>

                        <div class="mt-auto">
                            <a href="{{ route('products.edit', $product['id']) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('products.destroy', $product['id']) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

</body>
</html>
