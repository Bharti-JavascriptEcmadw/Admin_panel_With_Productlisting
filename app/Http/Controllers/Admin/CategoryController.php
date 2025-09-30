<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Section;

class CategoryController extends Controller
{   

    // ! show cateogry page view list 
    public function index(){
        $categories = Category::with('section')->get();
        // return $categories;

        return view('categories.index', compact('categories'));
    }



// ! create page view 
    public function create(){
        $sections = Section::all();
        return view('categories.create', compact('sections'));
    }


    // ! store 
    public function store(Request $request){

        try{
        $request->validate([
            'name'=>'required',
            'section_id'=>'required|exists:sections,id',
        ]);

       $categories= new Category();
       $categories->name= $request->name;
       $categories->section_id=$request->section_id;

       $categories->save();

        return redirect()->route('categories.index')->with('success','Category added!');
    }
    catch (\Throwable $e) {
        $message = $e->getMessage();


        return redirect()->back()
            ->with('error', $message)
            ->withInput();
    }
    }



    // !edit page 
    public function edit($id){
        $category = Category::find($id);
        $sections = Section::all();

         if (!$category) {
        return redirect()->route('categories.index')->with('error', 'Task not found.');
         }
    
        return view('categories.edit', compact('category','sections'));
    }



   

    // !! update 
    public function update(Request $request, $id){

        try{
        $request->validate([
            'name'=>'required',
            'section_id'=>'required|exists:sections,id',
        ]);
        $categories=Category::find($id);

    $categories->name = $request['name'];
    $categories->section_id = $request['section_id'];
    $categories->save();
    return redirect()->route('categories.index')->with('success','Category updated!');
        }
        catch (\Throwable $e) {
        $message = $e->getMessage();


        return redirect()->back()
            ->with('error', $message)
            ->withInput();
    }
    }


    // ! delete 
    public function destroy($id){

        $category= Category::find($id);
        $category->delete();
        return redirect()->route('categories.index')->with('success','Category deleted!');
    }
}
