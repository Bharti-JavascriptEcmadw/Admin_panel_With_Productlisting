<?php

namespace App\Http\Controllers\Front;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Controllers\Controller;

class CartController extends Controller
{
    // Show cart
    public function index()
    {
        $cart = session()->get ('cart', []);
        // return $cart;
        return view('website.cart', compact('cart'));
    }

 // Add to cart

public function add($id)
{
    $product = Product::find($id);

    $cart = session()->get('cart', []);

    if(isset($cart[$id])) {
        $cart[$id]['quantity']++;
    } else {
        $cart[$id] = [
            "name" => $product->name,
            "quantity" => 1,
            "price" => $product->price,
            "image" => $product->image
        ];
    }

    session()->put('cart', $cart);

    return redirect()->back()->with('success', 'Product added to cart!');
}









// Update cart quantities
   public function update(Request $request)
{
    $cart = session()->get('cart', []);

    if ($request->has('id') && $request->has('quantity')) {

        if ($request->quantity >= 1) {
            $cart[$request->id]['quantity'] = $request->quantity;

            session()->put('cart', $cart);
        }
    }

    return redirect()->back();
}

    // Remove product
    public function remove(Request $request)
    {
        if($request->id){
            $cart = session()->get('cart');
            unset($cart[$request->id]);
            session()->put('cart', $cart);
        }
        return redirect()->back();
    }
}
