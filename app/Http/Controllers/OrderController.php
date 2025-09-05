<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OrderController extends Controller
{
    public function order(Request $request){

        $order = Order::create([
        'user_id'=>auth()->user()->id,
            ]);

            $amount = 0;
          foreach (session('cart') as $key => $value) {
               OrderProduct::create([
              'order_id' => $order->id,
              'product_id' => $key ,
              'product_name'=> $value['name'],
              'quantity'=>$value['quantity'],
              'price'=>$value['price'],
            ]);
            $amount += $value['quantity'] * $value['price'];
          }
          $order->amount = $amount;
          $order->save();
            
          // @dd($order);
        
          return view('order');
          
          
    }

    // ====================================================

    public function orderbuy(Request $request){
       $validated = $request->validate([
            'full_name' => 'required|string',
            'phone' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'postal_code' => 'required|string',
            'delivery_company' => 'required|in:yalidine,livraisondz,naftal',
            'notes' => 'nullable|string'
        ]);

    //  client info
    $full_name = $request->input('full_name');
    $phone = $request->input('phone');
    $address = $request->input('address');
    $city = $request->input('city');
    $postal_code = $request->input('postal_code');
     
    switch($request->input('delivery_company')){
      case 'yalidine':
        
        $response = Http::withToken('VdipS6rSNmp_tgJIsex4qQgIv0g7n3kH')->get('https://api.polygon.io/v3/reference/dividends', [
           'client' =>  [
          'full_name' =>$full_name , 
          'phone' =>$phone , 
          'address' =>$address , 
          'city' =>$city , 
          'postal_code' =>$postal_code 
          ]
          
      ]
      );
        return $response->json();
        // @dd($response);
        break;

      case 'livraisondz':
        
        $response = Http::withToken()->post('', [
           'client' =>  [
          'full_name' =>$full_name , 
          'phone' =>$phone , 
          'address' =>$address , 
          'city' =>$city , 
          'postal_code' =>$postal_code 
          ]
      ]
      );
        return $response->jason();
        // @dd($response);
        break;

      case 'naftal':
        
        $response = Http::withToken()->post('', [
           'client' =>  [
          'full_name' =>$full_name , 
          'phone' =>$phone , 
          'address' =>$address , 
          'city' =>$city , 
          'postal_code' =>$postal_code 
          ]
      ]
      );
        return $response->jason();
        // @dd($response);
        break;
        default:
        return ;
    }
    
    }

}
