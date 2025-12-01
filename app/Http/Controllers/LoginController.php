<?php

namespace App\Http\Controllers;
use \App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
class LoginController extends Controller
{
    public function showLoginForm(){
         return view('login');
    }
    
public function login(Request $request)
{
    
   $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
        }

        if ($user->role === 'voter') {
            if ($user->status !== 'approved') {
                return back()->withErrors(['email' => 'You are not approved by admin yet.'])->withInput();
            }
        } elseif ($user->role !== 'admin') {
            return back()->withErrors(['email' => 'Invalid role.'])->withInput();
        }

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->route('admins.dashboard');
        } else { 
            return redirect()->route('voter.dashboard');
        }  
}
}