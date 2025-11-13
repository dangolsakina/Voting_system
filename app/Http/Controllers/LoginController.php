<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class LoginController extends Controller
{
    public function showLoginForm(){
         return view('login');
    }
    /*public function login(request $request){
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);
         
        
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); 

           
            if (Auth::user()->roles === 'admin') {
                return redirect()->route('voter.dashboard')->with('success', 'Welcome Admin!');//admin.dashboard hunu parxa
            } else {
                return redirect()->route('voter.dashboard')->with('success', 'Welcome Voter!');
            }
        }

       
        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }
*/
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
        dd('❌ Login failed', $credentials);
    }
}


    
}
