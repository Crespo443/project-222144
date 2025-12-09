<?php

namespace App\Http\Controllers;

use App\Models\data_user_model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegisterPage()
    {
        return view('register');
    }

    public function processRegister(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);

        
        $usernameExists = data_user_model::where('username', $request->username)->exists();
        if ($usernameExists) {
            return back()->withErrors(['username' => 'Username already taken']);
        }

    
        $emailExists = data_user_model::where('email', $request->email)->exists();
        if ($emailExists) {
            return back()->withErrors(['email' => 'Email already taken']);
        }

        data_user_model::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        return redirect('/')->with('success', 'Registration successful! Please login.');
    }
}
