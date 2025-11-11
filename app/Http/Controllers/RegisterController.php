<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('register');
    }
    public function register(Request $request){
        $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
        
    ]);
    $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'voter', // Automatically voter
    ]);
    Auth::login($user);
    return redirect()->route('voter.dashboard')
                         ->with('success', 'Registration successful. Welcome, voter!');

    }
   
}
