<div id="latestProductsWrapper" class="container mb-5">
    <h1 class="mb-5 text-center text-primary fw-bold">Latest Products</h1>
    <div class="row g-4">
        @foreach($products as $product)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card h-100 border-0 shadow-lg position-relative product-card">
                    @if($product->stock < 10)
                        <span class="badge bg-danger position-absolute top-0 start-0 m-2">Low Stock</span>
                    @elseif(rand(0,1))
                        <span class="badge bg-success position-absolute top-0 start-0 m-2">20% Off</span>
                    @endif
                    <img src="{{ $product->image ? asset($product->image) : 'https://via.placeholder.com/300x200' }}" class="card-img-top p-3 bg-white" style="height:200px; object-fit:contain;" alt="{{ $product->name }}">
                    <div class="card-body d-flex flex-column text-center">
                        <h5 class="card-title text-truncate">{{ $product->name }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($product->description, 50) }}</p>
                        <div class="mb-2">
                            <span class="fw-bold text-success fs-5">₹{{ $product->price }}</span>
                            @if(rand(0,1))
                                <span class="text-muted text-decoration-line-through ms-2">₹{{ $product->price + 10 }}</span>
                            @endif
                        </div>
                        <div class="mt-auto d-grid gap-2">
                          <form action="{{ route('cart.add', $product->id) }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-primary btn-sm w-100">Add to Cart</button>
</form>

                            <a href="#" class="btn btn-outline-dark btn-sm">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
