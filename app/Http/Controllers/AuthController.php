<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            return match ($user->role) {
                User::ROLE_KATEGORI => redirect()->route('kategori.index'),
                User::ROLE_TEKNISI  => redirect()->route('teknisi.index'),
                User::ROLE_KB       => redirect()->route('kb.index'),
                default             => redirect()->route('teknisi.index'),
            };
        }

        return back()->withErrors([
            'email' => 'Email atau password yang dimasukkan salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'role' => ['required', 'in:kategori,teknisi,kb'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->role = $validated['role'];
        $user->save();

        Auth::login($user);

        return match ($user->role) {
            User::ROLE_KATEGORI => redirect()->route('kategori.index'),
            User::ROLE_TEKNISI  => redirect()->route('teknisi.index'),
            User::ROLE_KB       => redirect()->route('kb.index'),
            default             => redirect()->route('teknisi.index'),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}