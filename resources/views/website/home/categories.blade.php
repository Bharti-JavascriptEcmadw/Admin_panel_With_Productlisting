<div id="categoriesWrapper" class="container mt-5">

    @php
        $fashionProducts = $products->filter(fn($product) => $product->section->name === 'Fashion');
    @endphp

    @if($fashionProducts->isNotEmpty())
        <div class="category-section mb-5">
            <h2 class="mb-4 text-primary fw-bold border-start border-4 ps-3">
                Fashion
            </h2>

            <div id="categoryCarouselFashion" class="carousel slide" data-bs-ride="false">
                <div class="carousel-inner">

                    @foreach ($fashionProducts->take(8)->chunk(4) as $chunkIndex => $chunk)
                        <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                            <div class="row g-3 justify-content-center">
                                @foreach ($chunk as $product)
                                    <div class="col-6 col-md-3">
                                        <div class="card product-card h-100 p-2 text-center shadow-sm position-relative">
                                            <img src="{{ $product->image ? asset($product->image) : '' }}"
                                                 class="card-img-top p-2 rounded" style="height:150px; object-fit:contain;">

                                            <div class="card-body d-flex flex-column p-2">
                                                <h6 class="card-title text-truncate" title="{{ $product->name }}">
                                                    {{ $product->name }}
                                                </h6>

                                                <div class="mb-1">
                                                    <span class="fw-bold text-success">₹{{ $product->price }}</span>
                                                    @if(rand(0,1))
                                                        <span class="text-muted text-decoration-line-through ms-1">
                                                            ₹{{ $product->price + 10 }}
                                                        </span>
                                                    @endif
                                                </div>

                                                <div class="mb-2">
                                                    @if($product->stock < 10)
                                                        <span class="badge bg-danger">Low Stock</span>
                                                    @else
                                                        <span class="badge bg-success">20% Off</span>
                                                    @endif
                                                </div>

                                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-auto">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary btn-sm w-100">
                                                        Add to Cart
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Arrow Controls -->
                <button class="carousel-control-prev" type="button" data-bs-target="#categoryCarouselFashion" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#categoryCarouselFashion" data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    @endif
</div>

<style>
    .product-card:hover {
        transform: translateY(-5px);
        transition: all 0.3s ease;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
    }

    /* Optional: Make arrows bigger and stand out */
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-size: 100%, 100%;
    }
</style>
