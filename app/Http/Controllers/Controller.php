<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Response;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function index()
    {
     return view('welcome');
    }
    // ======================================
    public function about()
    {
        return view('about');
    }
    // ======================================
    public function men()
    {
        // get all men product from database
        $product = \App\Models\Product::where('jender', 'men')->get();
        return view('menshoes', ['products' => $product]);
    }
    // ======================================
    public function women()
    {
      $product = \App\Models\Product::where('jender', 'women')->get();
        return view('womenshoes', ['products' => $product]);
    }
    // ======================================
    public function contact(){
        return view('ContactUs');
    }

    // =======================================
   
    // =======================================
    public function adminWomen()
    {
        $products = \App\Models\Product::where('jender','women')->get();
        return view('adminviews.Awomen', ['products' => $products]);
    }
    public function adminMen()
    {
        $products = \App\Models\Product::where('jender','men')->get();
        return view('adminviews.Amenshoes', ['products' => $products]);
    }
    // ===============================================================================
   
       
}
