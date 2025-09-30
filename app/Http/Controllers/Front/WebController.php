<?php

namespace App\Http\Controllers\Front;
use App\Http\Controllers\Controller;

use App\Models\Product;
use Illuminate\Http\Request;

class WebController extends Controller
{
    // Home page with product listing
    public function home()
    {
        $products = Product::with(['section', 'category', 'subcategory'])
            ->latest()
            ->paginate(10);

        return view('website.home.ho', compact('products'));
    }


}
