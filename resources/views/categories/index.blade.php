@extends('layouts.index')
@section('content')
<div class="container mt-4">
    <h3>Categories</h3>
    <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3"> Add Category</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>S.N</th>
            <th>Name</th>
            <th>Section</th>
            <th>Action</th>
        </tr>
        @foreach($categories as $category)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $category->name }}</td>
            <td>{{ $category->section->name ?? '-' }}</td>
            <td>
      <a href="{{ route('categories.edit',$category->id) }}" class="btn btn-sm btn-warning">Edit</a>
      <a href="{{ route('categories.delete',$category->id) }}" class="btn btn-sm btn-danger">Delete</a>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
