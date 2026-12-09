<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Display registration form
    public function showRegister()
    {
        return view("auth.register");
    }

    // Handle registration
    public function register(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|email|unique:users,email",
            "password" => "required|min:8|confirmed",
        ]);

        $user = User::create($validated);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route("courses.index")
            ->with("success", "Welcome, {$user->name}! Your account has been created");
    }

    // Display login form
    public function showLogin()
    {
        return view("auth.login");
    }

    // Handle login form submission
    public function login(Request $request)
    {
        $credentials = $request->validate([
            "email" => "required|email",
            "password" => "required",
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()
                ->intended(route("courses.index"));
        }

        return back()->withErrors([
            "email" => "The provided credentials are incorrect."
        ])->onlyInput("email");
    }

    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route("login");
    }
}
