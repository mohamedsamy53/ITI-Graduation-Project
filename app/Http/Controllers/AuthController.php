<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (auth()->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect('/jobs');
        }

        return back()->withErrors([
            'email' => 'The provided credentials are incorrect.',
        ]);
    }
    public function logout(Request $request)
    {
    auth()->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
   }
    public function showProfile()
{
    $user = auth()->user();

    return view('profile.edit', compact('user'));
}

public function updateProfile(Request $request)
{
    $user = auth()->user();

    $request->validate([
        'age' => 'nullable|integer',
        'job_title' => 'nullable|string',
        'profile_description' => 'nullable|string',
        'phone' => 'nullable|string',
        'skills' => 'nullable|string',
        'profile_image' => 'nullable|string',
        'resume' => 'nullable|string',
    ]);

    $user->update([
        'age' => $request->age,
        'job_title' => $request->job_title,
        'profile_description' => $request->profile_description,
        'phone' => $request->phone,
        'skills' => $request->skills,
        'profile_image' => $request->profile_image,
        'resume' => $request->resume,
    ]);

    return redirect('/profile');
} 
} 