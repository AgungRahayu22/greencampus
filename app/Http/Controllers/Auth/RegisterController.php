<?php

namespace App\Http\Controllers\Auth;


use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Tampilkan halaman form register
     */
    public function showRegistrationForm()
    {
        return view('login.register'); // pastikan view ada di resources/views/auth/register.blade.php
    }

    /**
     * Proses data register
     */
    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Simpan user ke database
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Login otomatis setelah register
        //auth()->login($user);

        // Redirect ke dashboard/home
        return redirect()->route('home')->with('success', 'Registrasi berhasil, selamat datang!');
    }
}
