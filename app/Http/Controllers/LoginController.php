<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class LoginController extends Controller
{
    public function showLoginForm(){
         return view('login');
    }
    
    public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
       if (Auth::attempt($credentials)) {
          $request->session()->regenerate();

       if (Auth::user()->role === 'admin') {
           return redirect()->route('admin.dashboard');
        } 
       else {
           return redirect()->route('voter.dashboard');
    }
}

    } else {
        dd(' Login failed', $credentials);
    }
}


    
}
