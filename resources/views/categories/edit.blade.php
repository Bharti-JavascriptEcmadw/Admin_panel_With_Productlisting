@extends('layouts.index')
@section('content')
<div class="container mt-4">
    <h3>Edit Category</h3>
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
    <form action="{{ route('categories.update',$category->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $category->name }}">
        </div>
        <div class="mb-3">
    <label>Section</label>
    <select name="section_id" class="form-control" >
    <option value="">-- Select Section --</option>
    @foreach($sections as $section)
    <option value="{{ $section->id }}" {{ $category->section_id==$section->id ? 'selected':'' }}>
    {{ $section->name }}
    </option>
    @endforeach
    </select>
    </div>
        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
