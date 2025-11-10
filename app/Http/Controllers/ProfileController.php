<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(){
        return view('profile.edit');

    }

    public function update(){
        return redirect('/profile');

    }

    public function destroy(){
        return redirect('/');
    }

    public function show(){
        return view('profile.show');
    }
}
