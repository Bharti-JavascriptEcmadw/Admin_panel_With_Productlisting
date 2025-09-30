@extends('layouts.index')

@section('content')
<div class="container mt-4">
    <h3>Add Product</h3>

    <!-- Global error message -->
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Success message -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" >
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Price (₹)</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}" >
        </div>

        <div class="mb-3">
            <label class="form-label">Section</label>
            <select name="section_id" id="section" class="form-control" >
                <option value="">-- Select Section --</option>
                @foreach($sections as $section)
                    <option value="{{ $section->id }}" {{ old('section_id') == $section->id ? 'selected' : '' }}>
                        {{ $section->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3"> 
            <label class="form-label">Category</label>
            <select name="category_id" id="category" class="form-control">
                <option value="">-- Select Category --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Subcategory</label>
            <select name="subcategory_id" id="subcategory" class="form-control" >
                <option value="">-- Select Subcategory --</option>
                @foreach($subcategories as $subcategory)
                    <option value="{{ $subcategory->id }}" {{ old('subcategory_id') == $subcategory->id ? 'selected' : '' }}>
                        {{ $subcategory->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" value="{{ old('stock') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Product Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Save Product</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const section = document.getElementById('section');
    const category = document.getElementById('category');
    const subcategory = document.getElementById('subcategory');

    function fillDropdown(dropdown, data, placeholder) {
        dropdown.innerHTML = `<option value="">${placeholder}</option>`;
        data.forEach(item => dropdown.innerHTML += `<option value="${item.id}">${item.name}</option>`);
    }

    section.addEventListener('change', () => {
        const id = section.value;
        if(id){
            fetch(`/get-categories/${id}`)
                .then(res => res.json())
                .then(data => {
                    fillDropdown(category, data, '-- Select Category --');
                    fillDropdown(subcategory, [], '-- Select Subcategory --');
                });
        } else {
            fillDropdown(category, [], '-- Select Category --');
            fillDropdown(subcategory, [], '-- Select Subcategory --');
        }
    });

    category.addEventListener('change', () => {
        const id = category.value;
        if(id){
            fetch(`/get-subcategories/${id}`)
                .then(res => res.json())
                .then(data => fillDropdown(subcategory, data, '-- Select Subcategory --'));
        } else {
            fillDropdown(subcategory, [], '-- Select Subcategory --');
        }
    });

});
</script>

@endsection
