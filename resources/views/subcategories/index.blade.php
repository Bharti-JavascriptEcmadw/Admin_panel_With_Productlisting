@extends('layouts.index')
@section('content')
<div class="container mt-4">
    <h3>Subcategories</h3>
    <a href="{{ route('subcategories.create') }}" class="btn btn-primary mb-3"> Add Subcategory</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>S.N</th>
            <th>Name</th>
            <th>Category</th>
            <th>Action</th>
        </tr>
        @foreach($subcategories as $sub)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $sub->name }}</td>
            <td>{{ $sub->category->name ?? '-' }}</td>
            <td>
                <a href="{{ route('subcategories.edit',$sub->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <a href="{{ route('subcategories.delete',$sub->id) }}" class="btn btn-sm btn-danger">Delete</a>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
