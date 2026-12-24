<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index(){
        return view('products');

    }

    public function getItems(){
        return response()->json($this->loadData());
    }

    public function store(Request $request){    

    $request -> validate([
        "name" => "required",
        "quantity"=>"required|integer|min:0",
        "price"=>"required|numeric|min:0"
    ]);

    $items=$this->loadData();
    $items[]=[
        "id"=>uniqid(),
        "name"=>$request->name,
        "quantity"=>$request->quantity,
        "price"=>$request->price,

        "date"=>date('Y-m-d H:i:s')

    ];
    $jsonPath=storage_path('app/products.json');
    file_put_contents($jsonPath,json_encode($items,JSON_PRETTY_PRINT));
      return response()->json($items);

    }

    public function loadData(){
        $jsonPath=storage_path("app/products.json");
        if(!file_exists($jsonPath)){
            return [];
        }
        return json_decode(file_get_contents($jsonPath),true);
    }
}
