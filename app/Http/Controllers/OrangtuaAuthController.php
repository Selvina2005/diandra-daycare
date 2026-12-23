<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrangtuaAuthController extends Controller
{
    public function showLogin()
    {
        return view('orangtua.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->route('orangtua.berandaorangtua');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password tidak sesuai. Silakan periksa kembali!');
    }

    public function showRegister()
    {
        return view('OrangTua.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'no_telpon' => ['nullable', 'string', 'max:25'],
            'email'     => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'  => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'nama_lengkap' => $data['name'],
            'no_telpon'    => $data['no_telpon'] ?? null,
            'email'        => $data['email'],
            'password'     => $data['password'], // otomatis di-hash lewat casts() di model User
            'role'         => 'orangtua',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('orangtua.berandaorangtua');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('parent.login');
    }
}