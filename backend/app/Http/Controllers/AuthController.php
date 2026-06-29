<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginPage()
    {
        return view('login');
    }

    public function registerPage()
    {
         return view('register');
    }

    public function register(Request $request)
    {
            // Validate the form
    $request->validate([
        'name' => 'required|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|confirmed|min:3',
    ]);

    // Save the user
    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    // Go back to login page
    return redirect('/login')->with('success', 'Account created successfully!');
    }

    public function login(Request $request)
    {
         if (Auth::attempt([
        'email' => $request->email,
        'password' => $request->password,
    ])) {
        return response()->json([
            'success' => true,
            'message' => 'Login successful'
        ]);
    }

    return response()->json([
        'message' => 'Laravel reached',
        'success' => false,
        'message' => 'Invalid credentials'
    ], 401);
  
    }

    public function dashboard()
    {
         return view('dashboard');
    }

    public function logout(Request $request)
    {
      Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
    }
}