<?php

namespace App\Http\Controllers;

use App\Models\Product;
use GuzzleHttp\Handler\Proxy;
use Illuminate\Http\Request;

class CommerceController extends Controller
{
    public function indexPage(){
        $allProducts = Product::all();
        return view('index' , [
            "items" => $allProducts,
        ]);
    }

    public function showPage($card){
        // dd ("$product");

        $product_specified = Product::find($card);
        // dd("$product_specified");
        return view('show' , compact("product_specified"));
    }

    public function contactPage(){
        return view('contact');
    }


    public function productPage(){
        return view ('product_detail');
    }

    // public function productPage(){
    //     $allProducts = Product::all();
    //     // dd ($allProducts);
    //     return view ('product' , [
    //        "items" => $allProducts,
    // ]);
    // }


    // public function productPage(){
    //     $allProducts = Product::all();
    //     // dd ($allProducts);
    //     return view ('product' , compact("allProducts"));
    // }
}
