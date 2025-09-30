<div id="furnitureWrapper" class="container mb-5">
    <h2 class="mb-4 fw-bold border-start border-4 ps-3" style="color:black">Furniture</h2>

    <div class="position-relative">
        <!-- Slider Wrapper -->
        <div class="d-flex overflow-hidden pb-2 deals-slider" id="furnitureSlider" style="color: black">
            @php
                $furnitureProducts = $products->filter(fn($product) => $product->section->name === 'Furniture')->take(10);
            @endphp

            @foreach($furnitureProducts as $product)
                <div class="card border-0 shadow-sm product-card flex-shrink-0 me-3" style="min-width: 180px;">
                    <img src="{{ $product->image ? asset($product->image) : 'https://via.placeholder.com/180x120' }}" 
                         class="card-img-top p-2 rounded" style="height:120px; object-fit:contain;">
                    <div class="card-body p-2 text-center d-flex flex-column">
                        <h6 class="card-title text-truncate" title="{{ $product->name }}">{{ $product->name }}</h6>
                        <span class="fw-bold text-success mt-1">₹{{ $product->price }}</span>

                        <div class="mt-auto d-flex flex-column gap-1">
                            <!-- Add to Cart Button -->
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    Add to Cart
                                </button>
                            </form>

                            <!-- View Details Button -->
                            <a href="{{ route('website.about') }}" class="btn btn-outline-secondary btn-sm w-100">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Left Arrow -->
        <button class="btn btn-dark rounded-circle position-absolute top-50 start-0 translate-middle-y shadow" id="furniturePrev" style="z-index:10;">
            <i class="bi bi-chevron-left"></i>
        </button>

        <!-- Right Arrow -->
        <button class="btn btn-dark rounded-circle position-absolute top-50 end-0 translate-middle-y shadow" id="furnitureNext" style="z-index:10;">
            <i class="bi bi-chevron-right"></i>
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const furnitureSlider = document.getElementById('furnitureSlider');
    const furniturePrev = document.getElementById('furniturePrev');
    const furnitureNext = document.getElementById('furnitureNext');
    const scrollAmount = 200; // Amount to scroll per click

    furniturePrev.addEventListener('click', () => {
        furnitureSlider.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
    });

    furnitureNext.addEventListener('click', () => {
        furnitureSlider.scrollBy({ left: scrollAmount, behavior: 'smooth' });
    });
});
</script>

<style>
.product-card {
    transition: transform 0.3s, box-shadow 0.3s;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}
.deals-slider {
    scroll-behavior: smooth;
}
.deals-slider::-webkit-scrollbar {
    height: 8px;
}
.deals-slider::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}
.deals-slider::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}
.deals-slider::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
#furniturePrev, #furnitureNext {
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0.8;
    transition: opacity 0.2s;
}
#furniturePrev:hover, #furnitureNext:hover {
    opacity: 1;
}
@media (max-width: 768px) {
    .product-card {
        min-width: 140px;
    }
    #furniturePrev, #furnitureNext {
        width: 30px;
        height: 30px;
    }
}
</style>
