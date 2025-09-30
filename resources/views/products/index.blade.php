@extends('layouts.index')

@section('content')

<style>
/* Table styling */
.product-table table {
    width: 100%;
    table-layout: auto;
    border-collapse: collapse;
}
.product-table th, .product-table td {
    padding: 0.5rem;
    word-break: break-word;
    overflow-wrap: break-word;
}
.product-table td.truncate {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.product-table td img.img-table {
    width: 50px;
    height: 50px;
    object-fit: cover;
}

/* Cards for mobile */
.product-card { display: none; }
@media (max-width: 700px) {
    .product-table { display: none; }
    .product-card { display: flex; flex-wrap: wrap; }
}
.allproduct {
    color:white;
}
</style>

<div class="container mt-4 bg-dark text-light p-3 rounded ">
    <h3 class="allproduct">All Products</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3 text-end">
        <a href="{{ route('products.create') }}" class="btn btn-primary">Add Product</a>
    </div>

    {{-- Loop through each section --}}
    @foreach($productsBySection as $sectionName => $products)
        <h4 class="mt-4 allproduct">{{ $sectionName }}</h4>

        {{-- Table for large screens --}}
        <div class="product-table mb-4">
            <table class="table table-bordered table-hover table-dark align-middle text-light">
                <thead>
                    <tr>
                        <th>S.N</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Section</th> 
                        <th>Category</th>
                        <th>Subcategory</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($product->image)
                                <img src="{{ asset($product->image) }}" class="rounded img-table">

                           @else
                                    <p>No image uploaded</p>

                            @endif
                        </td>
                        <td class="truncate">{{ $product->name }}</td>
                        <td class="truncate">{{ $product->description ?? '-' }}</td>
                        <td>₹{{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->section->name ?? '-' }}</td> 
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>{{ $product->subcategory->name ?? '-' }}</td>
                        <td>{{ $product->stock ?? '-' }}</td>
                        <td>
    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning mb-1 w-100">Edit</a>
    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline w-100" onsubmit="return confirm('Are you sure to delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger w-100 mt-1">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="product-card row">
            @foreach($products as $product)
            <div class="col-12 mb-3">
                <div class="card bg-dark text-light h-100">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" style="height:200px; object-fit:cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">{{ $product->description ?? '-' }}</p>
                        <p class="mb-1"><strong>Price:</strong> ₹{{ number_format($product->price,2) }}</p>
                        <p class="mb-1"><strong>Section:</strong> {{ $product->section->name ?? $sectionName }}</p>
                        <p class="mb-1"><strong>Category:</strong> {{ $product->category->name ?? '-' }}</p>
                        <p class="mb-1"><strong>Subcategory:</strong> {{ $product->subcategory->name ?? '-' }}</p>
                        <p class="mb-2"><strong>Stock:</strong> {{ $product->stock ?? '-' }}</p>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning mb-1 w-100">Edit</a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline w-100" onsubmit="return confirm('Are you sure to delete this product?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger w-100 mt-1">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endforeach

</div>

@endsection
