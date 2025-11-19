<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
Use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterAdminController extends Controller
{
   public function showAdminRegister()
    {
        return view('adminregister');
    }
    public function adminregister(Request $request){
        $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
        
    ]);
    $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin', // Automatically voter
    ]);
    Auth::login($user);
    return redirect()->route('admins.dashboard')
                         ->with('success', 'Registration successful. Welcome, admin!');

    }
}
