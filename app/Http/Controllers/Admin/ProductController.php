<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

use App\Models\Section;
use App\Models\Subcategory;

class ProductController extends Controller
{

    // ! show home page 

    public function home(){
        return view('Frontend.home');
    }


//!  create products page ,  Show create form
public function create()
{
    $sections = Section::all();
    $categories = Category::all();
    $subcategories = SubCategory::all();

    return view('products.create', compact('sections', 'categories', 'subcategories'));
}


// !!  product list pagee 

public function index()
{

    // return Product::with(['section','category','subcategory'])->get();
    // return Section::with('categories')->get();
  

    $products = Product::with(['section', 'category', 'subcategory'])
                       ->latest()
                        ->paginate(10);
                    // return $products;

        //group by section name 
        $productsBySection = $products->groupBy(function($product) {
        return $product->section ? $product->section->name : 'No Section';
    });

    return view('products.index', compact('productsBySection'));



    //  $products = Product::latest()->paginate(10);
    // $products=Product::all();
    // return $products;
    // $product= compact('products');
    // return view('products.index')->with($product);
}


  
// ! edit page view 
public function edit($id, Request $request)
{  
    $product = Product::findOrFail($id); // never null
    $sections = Section::all();
    $categories = Category::all();
    $subcategories = Subcategory::all();

    if (!$product) {
        return redirect()->route('products.index')->with('error', 'Product not found.');
    }
//    $product=compact('product','sections','categories','subcategories');
    // return view('products.edit')->with('product');

        return view('products.edit', compact('product','sections','categories','subcategories'));

}


//! Update Product

public function update(Request $request,  $id)
{

    try{
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric',
        'stock' => 'nullable|integer',
        'section_id' => 'required|exists:sections,id',
        'category_id' => 'required|exists:categories,id',
        'subcategory_id' => 'required|exists:subcategories,id',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);
     
    $product=Product::find($id);

   
    $product->name = $request['name'];
    $product->description = $request['description'];
    $product->price = $request['price'];
    $product->stock = $request['stock'?? 00];

    $product->section_id = $request['section_id'];
    $product->category_id = $request['category_id'];
    $product->subcategory_id = $request['subcategory_id'];

    // Handle image update
    if ($request->hasFile('image')) {
        // Delete old image if exists
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }

        $filename = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/products'), $filename);
        $product->image = 'uploads/products/' . $filename;
    }

    if (!$product) {
        return redirect()->route('products.index')->with('error', 'Product not found.');
    }
    $product->save();

    return redirect()->route('products.index')->with('success', 'Product updated successfully!');

}
catch (\Exception $e) {
      
        return redirect()->back()
            ->with('error', $e->getMessage())
            ->withInput();
    }
}







//! Delete Product
public function destroy($id)
{
    $product = Product::find($id);
    if (!$product) {
        return redirect()->route('products.index')->with('error', 'Product not found.');
    }
    $product->delete();

    return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
}


//! Store product



public function store(Request $request)
{

    try{
    // Validation
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'section_id' => 'required|exists:sections,id',
        'category_id' => 'required|exists:categories,id',
        'subcategory_id' => 'required|exists:subcategories,id',
        'stock' => 'required|integer|min:0',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    ]);

    // New product instance
    $product = new Product();

    $product->name = $request->name;
    $product->description = $request->description;
    $product->price = $request->price;
    $product->section_id = $request->section_id;
    $product->category_id = $request->category_id;
    $product->subcategory_id = $request->subcategory_id;
    $product->stock = $request->stock ?? 0;

    // Handle image upload
if ($request->hasFile('image')) {
    $file = $request->file('image');
    $filename = time() . '.' . $file->getClientOriginalExtension();
    $file->move(public_path('uploads/products'), $filename);
    $product->image = 'uploads/products/' . $filename;
}



    // Save product
    $product->save();

    return redirect()->route('products.index')->with('success', 'Product added successfully!');
}
catch (\Throwable $e) {
        $message = $e->getMessage();


        return redirect()->back()
            ->with('error', $message)
            ->withInput();
    }
}






public function getCategories($section_id)
{
    $categories = Category::where('section_id', $section_id)->get();
    // return $categories;
    return response()->json($categories);
}

public function getSubcategories($category_id)
{
    $subcategories = Subcategory::where('category_id', $category_id)->get();
    return response()->json($subcategories);
}


}