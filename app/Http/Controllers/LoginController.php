<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoginModel;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{

    public function showLoginPage()
    {
        return view('login');
    }

    public function processLogin(Request $request)
    {

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = LoginModel::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email not found.',
            ])->withInput();
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'Incorrect password.',
            ])->withInput();
        }

        session([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'user_username' => $user->username,
            'user_role' => $user->role,
        ]);

        if ($user->role === 'admin') {
            return redirect('/admin/dashboard')->with('success', 'Welcome back, ' . $user->name . '!');
        }
        return redirect('/index')->with('success', 'Login successful! Welcome, ' . $user->name . '!');
    }

    public function processLogout()
    {
        session()->flush();
        return redirect('/')->with('success', 'Logged out successfully');
    }
}
