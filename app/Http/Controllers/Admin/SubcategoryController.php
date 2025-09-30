<?php

namespace App\Http\Controllers\Admin;

use App\Models\Subcategory;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class SubcategoryController extends Controller
{
    // ! shwo all subbcateogry page 

    public function index(){
        $subcategories = Subcategory::with('category')->get();
        return view('subcategories.index', compact('subcategories'));
    }

    // !  create page 
    public function create(){
        $categories = Category::all();
        return view('subcategories.create', compact('categories'));
    }


    // ! storre 

    public function store(Request $request){

        try{
        $request->validate([
            'name'=>'required',
            'category_id'=>'required|exists:categories,id',
        ]);
        $subcategories= new Subcategory();

        $subcategories->name=$request['name'];
        $subcategories->category_id=$request['category_id'];

        $subcategories->save();
        return redirect()->route('subcategories.index')->with('success','Subcategory added!');
    }
    catch (\Throwable $e) {
        $message = $e->getMessage();


        return redirect()->back()
            ->with('error', $message)
            ->withInput();
    }
    }


    //!  edit page  

    public function edit($id){
        $subcategory = Subcategory::findOrFail($id);
        $categories = Category::all();

        return view('subcategories.edit', compact('subcategory','categories'));
    }

    // ! update stor 

    public function update(Request $request, $id){

        try{
        $request->validate([
            'name'=>'required',
            'category_id'=>'required|exists:categories,id',
        ]);
        $subcategories=Subcategory::find($id);
        $subcategories->name=$request['name'];
        $subcategories->category_id=$request['category_id'];
        $subcategories->save();
        if (!$subcategories) {
          return redirect()->route('subcategories.index')->with('error', 'Task not found.');
        };
        return redirect()->route('subcategories.index')->with('success','Subcategory updated!');
    }
    catch (\Throwable $e) {
        $message = $e->getMessage();


        return redirect()->back()
            ->with('error', $message)
            ->withInput();
    }
    }


    // !  delete 
    public function destroy($id){

        $subcategories= Subcategory::find($id);
        $subcategories->delete();
        return redirect()->route('subcategories.index')->with('success','Subcategory deleted!');
    }
}
