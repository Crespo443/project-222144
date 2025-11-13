<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function showLoginPage()
    {
        return view('login');
    }

    public function processLogin(Request $request)
    {
        return view('postIndex');
    }

    public function processLogout()
    {
        return view('login');
    }

    public function showRegisterPage()
    {
        return view('register');
    }

    public function processRegister()
    {
        return redirect('login');
    }

    public function showPostsIndex()
    {
        return view('postIndex');
    }

    public function showFollowingPosts()
    {
        return view('postIndex');
    }

    public function showMyPosts()
    {
        return view('postIndex');
    }

    public function showCreatePostPage()
    {
        return view('postCreate');
    }

    public function processCreatePost(Request $request)
    {
        return view('postIndex');
    }

    public function showEditPostPage($slug)
    {
        return view('postEdit');
    }

    public function processUpdatePost()
    {
        return view('postIndex');
    }

    public function processDeletePost()
    {
        return view('postIndex');
    }

    public function showPostDetail()
    {
        return view('postShow');
    }

    public function showMyPostDetail()
    {
        return view('mypost');
    }

    public function showUserProfile()
    {
        return view('profileShow');
    }

    public function showEditProfilePage()
    {
        return view('profileEdit');
    }

    public function processUpdateProfile()
    {
        return back();
    }

    public function processDeleteProfile()
    {
        return redirect('/');
    }

    public function processClap($postId)
    {
        return back();
    }

    public function processComment()
    {
        return back();
    }

    public function processFollow()
    {
        return back();
    }

    public function showAdminDashboard()
    {
        return view('adminDashboard');
    }

    public function showAdminUsers()
    {
        return view('adminUsers');
    }

    public function showAdminPosts()
    {
        return view('adminPosts');
    }

    public function showAdminComments()
    {
        return view('adminComments');
    }

    public function processAdminDeleteUser()
    {
        return back();
    }

    public function processAdminDeletePost()
    {
        return back();
    }

    public function processAdminDeleteComment()
    {
        return back();
    }
}
