@extends('layouts.index')
@section('content')
<div class="container mt-4">
    <h3>Edit Section</h3>
        @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    <form action="{{ route('sections.update', $section->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $section->name }}" >
        </div>
        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
