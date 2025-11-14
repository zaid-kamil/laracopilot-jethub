<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $users = [
            ['email' => 'user@blog.com', 'password' => 'user123', 'name' => 'John Doe', 'role' => 'user'],
            ['email' => 'author@blog.com', 'password' => 'author123', 'name' => 'Sarah Johnson', 'role' => 'author'],
            ['email' => 'editor@blog.com', 'password' => 'editor123', 'name' => 'Mike Chen', 'role' => 'editor']
        ];

        $email = $request->input('email');
        $password = $request->input('password');

        foreach ($users as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                session([
                    'user_logged_in' => true,
                    'user' => $user
                ]);
                return redirect()->route('user.dashboard');
            }
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $user = [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'role' => 'user'
        ];

        session([
            'user_logged_in' => true,
            'user' => $user
        ]);

        return redirect()->route('user.dashboard');
    }

    public function logout()
    {
        session()->forget(['user_logged_in', 'user']);
        return redirect()->route('home');
    }
}