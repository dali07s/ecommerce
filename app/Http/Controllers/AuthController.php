<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;






use Illuminate\Http\Request;

class AuthController extends Controller
{
     public function register(){

        return view('auth.register');
    }
    public function StoreNewUser(Request $request){
    
           request()->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:4|confirmed',
            'phone' => 'required|string|max:15',
        ]);

        //  User::create([
        //     'name' => $request->name,
        //     'email' => $request->email,
        //     'password' => Hash::make($request->password),
        // ]);
        // return to_route('store.home');
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
        ]);
        //  @dd($user);
        event(new Registered($user));

        Auth::login($user);
       
         return redirect()->route('store.home');
    
    }

    // =================================================================
    public function Login(){
        return view('auth.login');
    }
    // ==================================================================

    public function LoginUser(Request $request){
        request()->validate([
        'email' => 'required|email',
        'password' => 'required|string|min:6',
        ]);

        $email = $request->input('email');
        $password = $request->input('password');

        if (Auth()->attempt(['email' => $email, 'password' => $password])) {
            return redirect()->route('store.home')->with('success','login success.');
        }

        return redirect()->route('login')->with('error','user not found');

    }
}
