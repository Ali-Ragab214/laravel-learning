<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white text-center">
            <h3>Add New Product</h3>
        </div>

        <div class="card-body">
            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input name="name" class="form-control" placeholder="Enter product name">
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <input name="category" class="form-control" placeholder="Enter category">
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Price</label>
                        <input name="price" class="form-control" placeholder="Enter price">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stock</label>
                        <input name="stock" class="form-control" placeholder="Enter stock">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Rating</label>
                        <input name="rating" class="form-control" placeholder="Enter rating">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Image URL</label>
                    <input name="image" class="form-control" placeholder="Enter image link">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="4" class="form-control" placeholder="Write description"></textarea>
                </div>

                <button class="btn btn-success w-100">Save Product</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
