<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Product;


class CartController extends Controller
{
    //add cart logic here
    public function AddToCart(Request $request,$id){
        $cartproduct= product::find($id) ;

        $cart= session('cart',[]);
        
        $cart[$id]= [
             "name" => $cartproduct->name,
            "price" => $cartproduct->price,
            "jender" => $cartproduct->jender,
            "description" => $cartproduct->description,
            "image" => $cartproduct->image,
            'quantity' => $cartproduct->quantity,
        ];
        
        
        session()->put("cart",$cart);
        
        return redirect()->back()->with("success","new shoe added to cart");

    }

    // ==============================================================
    public function remove_from_cart(Request $request,$id){
        
      $cart = session('cart',[]);

      if(isset($cart[$id])){
        unset($cart[$id]);
       session()->put('cart',$cart);
        return redirect()->back()->with('success','product rmoved from cart');
    }
    return redirect()->with('error','failed');

      
    }
    // ======================================================================
    public function updatequantity(Request $request,$id){
        $quantity = request()->input('quantity');
        $cart = session('cart',[]);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = max(1,$quantity);
            session()->put('cart',$cart);
            return redirect()->back()->with('success','quntity updated');
        }
         return redirect()->with('error','failed');
    }

    // ======================================================================
   
}