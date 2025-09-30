@extends('website.layouts.app')

@section('title', 'Cart')

@section('content')
<div class="container" style="margin-top: 100px;">
    <h1 class="mb-4">Your Cart</h1>


    @if(session('cart') && count(session('cart')) > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
         @php $total = 0; @endphp
         
         @foreach(session('cart') as $id => $details) 
         @php $total += $details['price'] * $details['quantity']; @endphp
         <tr>
            {{-- @php
    dd(session('cart'));
@endphp --}}
        <td>{{ $details['name'] }}</td>
        <td>₹{{ $details['price'] }}</td>
        <td>


        <form action="{{ route('cart.update') }}" method="POST">
         @csrf
         <input type="hidden" name="id" value="{{ $id }}">
         <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1"
          style="width:60px;">
         <button type="submit" class="btn btn-sm btn-secondary">Update</button>
         </form>
         </td>
         <td>₹{{ $details['price'] * $details['quantity'] }}</td>
         <td>


         <form action="{{ route('cart.remove') }}" method="POST">
          @csrf
         <input type="hidden" name="id" value="{{ $id }}">
         <button type="submit" class="btn btn-sm btn-danger">Remove</button>
         </form>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3" class="text-end"><strong>Total</strong></td>
                    <td colspan="2"><strong>₹{{ $total }}</strong></td>
                </tr>
            </tbody>
        </table>
    @else
        <p>Your cart is empty.</p>
    @endif
</div>
@endsection
