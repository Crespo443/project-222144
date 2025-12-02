<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoginModel;
use Illuminate\Support\Facades\Hash;

class MenuController extends Controller
{

    public function showRegisterPage()
    {
        return view('register');
    }

    public function processRegister()
    {
        return view('login');
    }

    public function showPostsIndex()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }


        if (session('user_role') === 'admin') {
            return redirect('/admin/dashboard');
        }

        return view('postIndex');
    }

    public function showFollowingPosts()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') === 'admin') {
            return redirect('/admin/dashboard')->with('error', 'Admin cannot access user pages');
        }

        return view('postIndex');
    }

    public function showMyPosts()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') === 'admin') {
            return redirect('/admin/dashboard')->with('error', 'Admin cannot access user pages');
        }

        return view('postIndex');
    }

    public function showCreatePostPage()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') === 'admin') {
            return redirect('/admin/dashboard')->with('error', 'Admin cannot create posts');
        }

        return view('postCreate');
    }

    public function processCreatePost(Request $request)
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') === 'admin') {
            return redirect('/admin/dashboard')->with('error', 'Admin cannot create posts');
        }

        return view('postIndex');
    }

    public function showEditPostPage($slug)
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') === 'admin') {
            return redirect('/admin/dashboard')->with('error', 'Admin cannot edit posts');
        }

        return view('postEdit');
    }

    public function processUpdatePost()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') === 'admin') {
            return redirect('/admin/dashboard')->with('error', 'Admin cannot update posts');
        }

        return view('postIndex');
    }

    public function processDeletePost()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') === 'admin') {
            return redirect('/admin/dashboard')->with('error', 'Admin cannot delete posts here');
        }

        return view('postIndex');
    }

    public function showPostDetail()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        return view('postShow');
    }

    public function showMyPostDetail()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') === 'admin') {
            return redirect('/admin/dashboard')->with('error', 'Admin cannot access user posts');
        }

        return view('mypost');
    }

    public function showUserProfile()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        return view('profileShow');
    }

    public function showEditProfilePage()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') === 'admin') {
            return redirect('/admin/dashboard')->with('error', 'Admin cannot edit user profile');
        }

        return view('profileEdit');
    }

    public function processUpdateProfile()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') === 'admin') {
            return redirect('/admin/dashboard')->with('error', 'Admin cannot update profile');
        }

        return back();
    }

    public function processDeleteProfile()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') === 'admin') {
            return redirect('/admin/dashboard')->with('error', 'Admin cannot delete profile');
        }

        return redirect('/');
    }

    public function processClap($postId)
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') === 'admin') {
            return redirect('/admin/dashboard')->with('error', 'Admin cannot clap posts');
        }

        return back();
    }

    public function processComment()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') === 'admin') {
            return redirect('/admin/dashboard')->with('error', 'Admin cannot comment on posts');
        }

        return back();
    }

    public function processFollow()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') === 'admin') {
            return redirect('/admin/dashboard')->with('error', 'Admin cannot follow users');
        }

        return back();
    }

    public function showAdminDashboard()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') !== 'admin') {
            return redirect('/index')->with('error', 'Access denied. Admin only');
        }

        return view('adminDashboard');
    }

    public function showAdminUsers()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') !== 'admin') {
            return redirect('/index')->with('error', 'Access denied. Admin only');
        }

        return view('adminUsers');
    }

    public function showAdminPosts()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') !== 'admin') {
            return redirect('/index')->with('error', 'Access denied. Admin only');
        }

        return view('adminPosts');
    }

    public function showAdminComments()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') !== 'admin') {
            return redirect('/index')->with('error', 'Access denied. Admin only');
        }

        return view('adminComments');
    }

    public function processAdminDeleteUser()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') !== 'admin') {
            return redirect('/index')->with('error', 'Access denied. Admin only');
        }

        return back();
    }

    public function processAdminDeletePost()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') !== 'admin') {
            return redirect('/index')->with('error', 'Access denied. Admin only');
        }

        return back();
    }

    public function processAdminDeleteComment()
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        if (session('user_role') !== 'admin') {
            return redirect('/index')->with('error', 'Access denied. Admin only');
        }

        return back();
    }

    public function processLogout()
    {
        session()->flush();
        return redirect('/');
    }
}
