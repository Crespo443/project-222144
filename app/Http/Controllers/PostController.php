<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    //
    public function index() {
        return view('post.index');
    }

    public function create() {
        return view('post.create');
    }

    public function store(){
        return redirect('/index');
    }

    public function show(){
        return view('post.show');
    }

    public function edit(){
        return view('post.edit');
    }

    public function update(){
        return redirect('/index');
    }

    public function following(){
        return view('post.index');
    }

    public function myPost(){
        return view('post.index');
    }

    public function destory(){
        return redirect('/index');
    }
}
