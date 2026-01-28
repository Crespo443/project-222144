<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\data_user_model;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Clap;
use App\Models\Follow;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MenuController extends Controller
{


    public function showPostsIndex(Request $request)
    {
        $search = $request->get('search');
        $genre = $request->get('genre');
        $myPosts = $request->get('my_posts');

        $posts = Post::with(['user', 'claps', 'comments'])
            ->when($search, function ($query, $search) {
                return $query->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%");
                    });
            })
            ->when($genre, function ($query, $genre) {
                return $query->where('genre', $genre);
            })
            ->when($myPosts, function ($query) {
                return $query->where('user_id', session('user_id'));
            })
            ->latest()
            ->paginate(10);

        return view('postIndex', compact('posts', 'search', 'genre'));
    }

    public function showFollowingPosts()
    {
        $userId = session('user_id');
        $followingIds = Follow::where('follower_id', $userId)->pluck('following_id');

        $posts = Post::with(['user', 'claps', 'comments'])
            ->whereIn('user_id', $followingIds)
            ->latest()
            ->paginate(10);

        return view('postIndex', compact('posts'));
    }

    public function showMyPosts()
    {
        $userId = session('user_id');
        $posts = Post::with(['claps', 'comments'])
            ->where('user_id', $userId)
            ->latest()
            ->paginate(10);

        return view('mypost', compact('posts'));
    }

    public function showCreatePostPage()
    {
        return view('postCreate');
    }

    <?php
public function processCreatePost(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'genre' => 'required|string',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    ]);

    // Debug logging
    \Log::info('File upload attempt', [
        'has_file' => $request->hasFile('image'),
        'is_valid' => $request->file('image') ? $request->file('image')->isValid() : false,
        'storage_path' => storage_path('app/public/posts'),
        'directory_exists' => file_exists(storage_path('app/public/posts')),
        'is_writable' => is_writable(storage_path('app/public')),
    ]);

    // Create slug
    $slug = Str::slug($request->title);
    $originalSlug = $slug;
    $count = 1;
    while (Post::where('slug', $slug)->exists()) {
        $slug = $originalSlug . '-' . $count;
        $count++;
    }

    // Ensure directory exists
    $directory = storage_path('app/public/posts');
    if (!file_exists($directory)) {
        mkdir($directory, 0775, true);
    }

    // Upload image with error handling
    try {
        $imagePath = $request->file('image')->store('posts', 'public');
        \Log::info('Image uploaded successfully', ['path' => $imagePath]);
    } catch (\Exception $e) {
        \Log::error('Image upload failed', ['error' => $e->getMessage()]);
        return back()->withErrors(['image' => 'Upload failed: ' . $e->getMessage()])->withInput();
    }

    Post::create([
        'user_id' => session('user_id'),
        'title' => $request->title,
        'slug' => $slug,
        'content' => $request->content,
        'genre' => $request->genre,
        'image' => $imagePath,
    ]);

    return redirect('/index?my_posts=1')->with('success', 'Post created successfully!');
}

    public function showEditPostPage($slug)
    {
        $userId = session('user_id');
        $post = Post::where('slug', $slug)->where('user_id', $userId)->firstOrFail();

        return view('postEdit', compact('post'));
    }

    public function processUpdatePost(Request $request, $id)
    {
        $userId = session('user_id');
        $post = Post::where('id', $id)->where('user_id', $userId)->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'genre' => 'required|in:Technology,Education,Lifestyle,Business,Health',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'title.required' => 'Title is required',
            'content.required' => 'Content is required',
            'genre.required' => 'Genre is required',
            'image.image' => 'File must be an image',
            'image.max' => 'Image must not exceed 2MB',
        ]);

        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $count = 1;

        while (Post::where('slug', $slug)->where('id', '!=', $post->id)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        $updateData = [
            'title' => $request->title,
            'slug' => $slug,
            'content' => $request->content,
            'genre' => $request->genre,
        ];

        // Only update image if a new one is uploaded
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
            $updateData['image'] = $imagePath;
        }

        $post->update($updateData);

        return redirect('/@' . $post->user->username . '/' . $post->slug)->with('success', 'Post updated successfully!');
    }

    public function processDeletePost($id)
    {
        $userId = session('user_id');
        $post = Post::where('id', $id)->where('user_id', $userId)->firstOrFail();

        // Delete all related records first
        $post->comments()->delete();
        $post->claps()->delete();
        $post->delete();

        return redirect('/index?my_posts=1')->with('success', 'Post deleted successfully!');
    }

    public function showPostDetail($username, $slug)
    {
        $post = Post::with(['user', 'comments.user', 'claps'])
            ->whereHas('user', function ($query) use ($username) {
                $query->where('username', $username);
            })
            ->where('slug', $slug)
            ->firstOrFail();

        $userId = session('user_id');
        $isClapped = $post->isClappedBy($userId);
        $clapsCount = $post->claps->count();

        return view('postShow', compact('post', 'isClapped', 'clapsCount'));
    }

    public function showUserProfile($username)
    {
        $user = data_user_model::where('username', $username)->firstOrFail();
        $posts = Post::with(['claps', 'comments'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        $currentUserId = session('user_id');
        $isFollowing = Follow::where('follower_id', $currentUserId)
            ->where('following_id', $user->id)
            ->exists();

        $followersCount = $user->followersCount();
        $followingCount = $user->followingCount();

        return view('profileShow', compact('user', 'posts', 'isFollowing', 'followersCount', 'followingCount'));
    }

    public function processDeleteProfile()
    {
        return redirect('/');
    }

    public function processClap($postId)
    {
        $userId = session('user_id');
        $clap = Clap::where('post_id', $postId)->where('user_id', $userId)->first();

        if ($clap) {
            $clap->delete();
        } else {
            Clap::create([
                'post_id' => $postId,
                'user_id' => $userId,
            ]);
        }

        return back();
    }

    public function processComment(Request $request, $slug)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
        ], [
            'comment.required' => 'Comment cannot be empty',
        ]);

        $post = Post::where('slug', $slug)->firstOrFail();

        Comment::create([
            'post_id' => $post->id,
            'user_id' => session('user_id'),
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Comment added successfully!');
    }

    public function processFollow($username)
    {
        $userId = session('user_id');
        $targetUser = data_user_model::where('username', $username)->firstOrFail();

        if ($targetUser->id == $userId) {
            return back()->with('error', 'You cannot follow yourself');
        }

        $follow = Follow::where('follower_id', $userId)
            ->where('following_id', $targetUser->id)
            ->first();

        if ($follow) {
            $follow->delete();
        } else {
            Follow::create([
                'follower_id' => $userId,
                'following_id' => $targetUser->id,
            ]);
        }

        return back();
    }

    public function showAdminDashboard()
    {
        $totalUsers = data_user_model::count();
        $totalPosts = Post::count();
        $totalComments = Comment::count();
        $recentPosts = Post::with('user')->latest()->take(5)->get();

        return view('adminDashboard', compact('totalUsers', 'totalPosts', 'totalComments', 'recentPosts'));
    }

    public function showAdminUsers(Request $request)
    {
        $search = $request->get('search');

        $users = data_user_model::withCount(['posts', 'comments'])
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('adminUsers', compact('users', 'search'));
    }

    public function showAdminPosts(Request $request)
    {
        $search = $request->get('search');

        $posts = Post::with(['user'])
            ->withCount(['comments', 'claps'])
            ->when($search, function ($query, $search) {
                return $query->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10);

        return view('adminPosts', compact('posts', 'search'));
    }

    public function showAdminComments(Request $request)
    {
        $search = $request->get('search');

        $comments = Comment::with(['user', 'post'])
            ->when($search, function ($query, $search) {
                return $query->where('comment', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%");
                    })
                    ->orWhereHas('post', function ($q) use ($search) {
                        $q->where('title', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10);

        return view('adminComments', compact('comments', 'search'));
    }

    public function processAdminDeleteUser($id)
    {
        $user = data_user_model::findOrFail($id);

        if ($user->role === 'admin') {
            return back()->with('error', 'Cannot delete admin user');
        }

        $user->delete();
        return back()->with('success', 'User deleted successfully');
    }

    public function processAdminDeletePost($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return back()->with('success', 'Post deleted successfully');
    }

    public function processAdminDeleteComment($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return back()->with('success', 'Comment deleted successfully');
    }

    public function processLogout()
    {
        session()->flush();
        return redirect('/');
    }
}
