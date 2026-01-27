<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\data_user_model;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function showEditProfilePage()
    {
        $id = session('user_id');
        $user = data_user_model::find($id);
        return view('profileEdit', compact('user'));
    }

    public function processUpdateProfile(Request $request)
    {
        $id = session('user_id');
        $user = data_user_model::find($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email' => 'required|email',
            'bio' => 'nullable|string|max:1000',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $usernameExists = data_user_model::where('username', $request->username)
            ->where('id', '!=', $user->id)
            ->exists();
        if ($usernameExists) {
            return back()->withErrors(['username' => 'Username already taken']);
        }

        $emailExists = data_user_model::where('email', $request->email)
            ->where('id', '!=', $user->id)
            ->exists();
        if ($emailExists) {
            return back()->withErrors(['email' => 'Email already taken']);
        }

        $updateData = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'bio' => $request->bio,
        ];

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar && file_exists(storage_path('app/public/' . $user->avatar))) {
                unlink(storage_path('app/public/' . $user->avatar));
            }

            $file = $request->file('avatar');
            $filename = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
            $file->storeAs('avatars', $filename, 'public');
            $updateData['avatar'] = 'avatars/' . $filename;
        }

        $user->update($updateData);

        session([
            'user_name' => $user->name,
            'user_username' => $user->username,
            'user_email' => $user->email,
        ]);

        return back()->with('success', 'Profile updated successfully!');
    }

    public function processUpdatePassword(Request $request)
    {
        $id = session('user_id');
        $user = data_user_model::find($id);

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $passwordMatch = Hash::check($request->current_password, $user->password);
        if (!$passwordMatch) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated successfully!');
    }

    public function processDeleteAccount(Request $request)
    {
        $id = session('user_id');
        $user = data_user_model::find($id);

        // Delete all user's posts (which will cascade to comments and claps)
        $user->posts()->each(function ($post) {
            $post->comments()->delete();
            $post->claps()->delete();
            $post->delete();
        });

        // Delete all user's comments
        $user->comments()->delete();

        // Delete all user's claps
        $user->claps()->delete();

        // Delete all follows (as follower and as followed)
        $user->followers()->delete();
        $user->following()->delete();

        // Delete the user account
        $user->delete();

        // Clear the session
        session()->flush();

        return redirect('/')->with('success', 'Your account has been deleted successfully.');
    }
}
