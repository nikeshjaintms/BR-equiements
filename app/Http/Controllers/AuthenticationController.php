<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthenticationController extends Controller
{
    public function login(Request $request)
    {
        if (Auth::check() && auth()->user()->role_id == User::ADMIN_ROLE) {
            return redirect()->route('admin_home');
        }
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Please enter your username.',
            'password.required' => 'Please enter your password.',
        ]);

        $credentials = [
            'username' => trim($validated['username']),
            'password' => $validated['password'],
        ];

        if (Auth::attempt($credentials)) { 
            $request->session()->regenerate();
            if (auth()->user()->role_id == User::ADMIN_ROLE) {
                return redirect()->route('admin_home')->with('success', 'Welcome back, Administrator!');
            }
            return redirect()->route('home');
        } else {
            return redirect()->route('login')->withInput($request->only('username'))->with('danger', 'Invalid username or password. Please try again.');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'You have been logged out safely.');
    }
}
