<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Pest\Support\View;

class ProductWebController extends Controller
{
 public function index(){
    $products=Product::query()->paginate(5);
    return view('products.index',compact('products'));
 }
 public function create(){
   return view('products.create');
 }
 public function store(StoreProductRequest $request){
    $products=Product::query()->create($request->validated());
     return redirect()->route('products.index');
 }
}
