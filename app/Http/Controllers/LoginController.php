<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    //

    public function create() {
        return view('auth.login');
    }

    public function store() {
        return view('post.index');
    }

    public function createForgotPassword() {
        return view('auth.forgot-password');
    }

    public function storeForgotPassword() {
        return view('auth.reset-password');
    }

    public function storeResetPassword(){
        return view('auth.login');
    }

    public function updatePassword() {
        return back();
    }

    public function logout(){
        return redirect('/');
    }
}

