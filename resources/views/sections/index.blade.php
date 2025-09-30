@extends('layouts.index')
@section('content')
<div class="container mt-4">
    <h3>Sections</h3>
    <a href="{{ route('sections.create') }}" class="btn btn-primary mb-3">Add Section</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <tr><th>S.N</th><th>Name</th><th>Action</th></tr>
        @foreach($sections as $section)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $section->name }}</td>
            <td>
                <a href="{{ route('sections.edit',$section->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <a href="{{ route('sections.delete',$section->id) }}" class="btn btn-sm btn-danger">Delete</a>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
