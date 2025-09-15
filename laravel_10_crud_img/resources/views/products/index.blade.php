    <!doctype html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Product List</title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                background-color: #f8f9fa;
            }

            .product-header {
                margin-top: 40px;
                margin-bottom: 30px;
            }

            .table th,
            .table td {
                vertical-align: middle;
            }

            .btn-info {
                background-color: #17a2b8;
                border: none;
            }

            .btn-warning {
                background-color: #ffc107;
                border: none;
            }

            .btn-danger {
                background-color: #dc3545;
                border: none;
            }

            .btn-sm:hover {
                opacity: 0.9;
            }
        </style>
    </head>

    <body>
        <div class="container">
            <h2 class="text-center product-header fw-bold text-uppercase">🛒 Products</h2>

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @elseif (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="">
                <a href="{{ route('products.create') }}" class="btn btn-primary add-btn my-2">➕ Add New Product</a>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <table class="table table-hover table-bordered align-middle text-center mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Description</th>
                                <th scope="col">Image</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td class="fw-semibold">{{ $product->name }}</td>
                                    <td>{{ $product->description }}</td>
                                    <td>
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image"
                                                class="img-thumbnail rounded-circle" style="width: 60px; height: 60px;">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td class="w-25">
                                        <div class="d-flex justify-content-center gap-2">
                                            <!-- View Button -->
                                            <button type="button" class="btn btn-info px-3" data-bs-toggle="modal"
                                                data-bs-target="#viewModal" 
                                                data-id="{{ $product->id }}"
                                                data-name="{{ $product->name }}"
                                                data-description="{{ $product->description }}"
                                                data-image="{{ asset('storage/' . $product->image) }}">
                                                View
                                            </button>

                                            <!-- Edit Button -->
                                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning px-3">Edit</a>

                                            <!-- Delete Button -->
                                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger px-3">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-muted">No products available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

        <!-- Modal for Product Details -->
        <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewModalLabel">Product Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Product details go here -->
                        <div class="mb-3">
                            <strong>Name:</strong> <span id="modalProductName"></span>
                        </div>
                        <div class="mb-3">
                            <strong>Description:</strong> <span id="modalProductDescription"></span>
                        </div>
                        <div class="mb-3">
                            <strong>Image:</strong> <img id="modalProductImage" src="" alt="Product Image" class="img-thumbnail" style="width: 150px; height: 150px;">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- JavaScript to Handle Modal Content -->
        <script>
            var viewModal = document.getElementById('viewModal');
            viewModal.addEventListener('show.bs.modal', function (event) {
                // Get the button that triggered the modal
                var button = event.relatedTarget;

                // Extract data attributes from the button
                var productName = button.getAttribute('data-name');
                var productDescription = button.getAttribute('data-description');
                var productImage = button.getAttribute('data-image');

                // Set modal content
                document.getElementById('modalProductName').textContent = productName;
                document.getElementById('modalProductDescription').textContent = productDescription;
                document.getElementById('modalProductImage').src = productImage;
            });
        </script>

    </body>

    </html>
