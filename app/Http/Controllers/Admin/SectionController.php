<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Section;
use App\Http\Controllers\Controller;



class SectionController extends Controller
{

    // ! view page of sections list of section 

    public function index() {
        $sections = Section::all();
        return view('sections.index', compact('sections'));
    }

    // ! create section pge 

    public function create() {
        return view('sections.create');
    }


    // !store 

    public function store(Request $request) {

        try{
        $request->validate(['name' => 'required|string|max:255']);
        
        $sections= new Section();
        $sections->name=$request['name'];
       $sections->save();

        return redirect()->route('sections.index')->with('success', 'Section created successfully!');
        }
        catch (\Throwable $e) {
        $message = $e->getMessage();


        return redirect()->back()
            ->with('error', $message)
            ->withInput();
    }
    }

    // ! edit page 
    public function edit($id){

        $section= Section::find($id);
          if (!$section) {
        return redirect()->route('sections.index')->with('error', 'section not found.');
    }
    
    $data=compact('section');
  

    return view('sections.edit')->with($data);
     
    }


    // ! update 

    public function update(Request $request, $id){

        try{

        $request->validate(['name' => 'required|string'], );
        $section=Section::find($id);
         $section->name=$request['name'];
        $section->save();
        return redirect()->route('sections.index')->with('success', 'section updated successfully.');
        }
        catch (\Throwable $e) {
        $message = $e->getMessage();


        return redirect()->back()
            ->with('error', $message)
            ->withInput();
    }


    }

    
    public function destroy ($id){
        $section=Section::find($id);

        if(!$section){
            return redirect()->route('sections.index')->with('error','section not found');
        }
        $section->delete();
    return redirect()->route('sections.index')->with('success', 'section deleted successfully.');

    }
}
 
  



