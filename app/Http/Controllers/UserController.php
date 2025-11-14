<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dashboard()
    {
        if (!session('user_logged_in')) {
            return redirect()->route('login');
        }

        $user = session('user');
        
        $stats = [
            'posts_published' => 12,
            'total_views' => 15420,
            'total_comments' => 89,
            'followers' => 234
        ];

        $recentPosts = [
            [
                'id' => 1,
                'title' => 'My Latest Blog Post',
                'status' => 'published',
                'views' => 1250,
                'comments' => 15,
                'published_at' => '2024-01-15'
            ],
            [
                'id' => 2,
                'title' => 'Draft Article in Progress',
                'status' => 'draft',
                'views' => 0,
                'comments' => 0,
                'published_at' => null
            ]
        ];

        return view('user.dashboard', compact('user', 'stats', 'recentPosts'));
    }

    public function profile()
    {
        if (!session('user_logged_in')) {
            return redirect()->route('login');
        }

        $user = session('user');
        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        if (!session('user_logged_in')) {
            return redirect()->route('login');
        }

        $user = session('user');
        $user['name'] = $request->input('name');
        $user['bio'] = $request->input('bio');
        
        session(['user' => $user]);
        return back()->with('success', 'Profile updated successfully');
    }
}