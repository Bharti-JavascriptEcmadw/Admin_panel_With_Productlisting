<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\SubcategoryController;




// Home page 

Route::get('/',[ProductController::class, 'home'])->name('homepage');

// products 

Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');      
Route::get('/products/{id}', [ProductController::class, 'edit'])->name('products.edit'); 
Route::put('/products/update/{id}', [ProductController::class, 'update'])->name('products.update'); 
Route::delete('/products/delete/{id}', [ProductController::class, 'destroy'])->name('products.destroy'); 


Route::get('/get-categories/{section}', [ProductController::class, 'getCategories']);
Route::get('/get-subcategories/{category}', [ProductController::class, 'getSubcategories']);




// Sections
Route::get('/sections', [SectionController::class,'index'])->name('sections.index');
Route::get('/sections/create', [SectionController::class,'create'])->name('sections.create');
Route::post('/sections/store', [SectionController::class,'store'])->name('sections.store');
Route::get('/sections/edit/{id}', [SectionController::class,'edit'])->name('sections.edit');
Route::post('/sections/update/{id}', [SectionController::class,'update'])->name('sections.update');
Route::get('/sections/delete/{id}', [SectionController::class,'destroy'])->name('sections.delete');

// Categories
Route::get('/categories', [CategoryController::class,'index'])->name('categories.index');
Route::get('/categories/create', [CategoryController::class,'create'])->name('categories.create');
Route::post('/categories/store', [CategoryController::class,'store'])->name('categories.store');
Route::get('/categories/edit/{id}', [CategoryController::class,'edit'])->name('categories.edit');
Route::post('/categories/update/{id}', [CategoryController::class,'update'])->name('categories.update');
Route::get('/categories/delete/{id}', [CategoryController::class,'destroy'])->name('categories.delete');

// Subcategories
Route::get('/subcategories', [SubcategoryController::class,'index'])->name('subcategories.index');
Route::get('/subcategories/create', [SubcategoryController::class,'create'])->name('subcategories.create');
Route::post('/subcategories/store', [SubcategoryController::class,'store'])->name('subcategories.store');
Route::get('/subcategories/edit/{id}', [SubcategoryController::class,'edit'])->name('subcategories.edit');
Route::post('/subcategories/update/{id}', [SubcategoryController::class,'update'])->name('subcategories.update');
Route::get('/subcategories/delete/{id}', [SubcategoryController::class,'destroy'])->name('subcategories.delete');

require __DIR__ . '/website.php';
