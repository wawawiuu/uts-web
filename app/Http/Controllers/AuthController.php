<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\ActivationEmail;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        // Buat token unik untuk aktivasi
        $token = Str::random(60);

        // Simpan user baru dengan token
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin_gudang',
            'is_active' => false,
            'activation_token' => $token,
        ]);

        // Buat link aktivasi
        $activationLink = route('activate.account', $token);

        // Kirim email aktivasi
        Mail::to($user->email)->send(new ActivationEmail($user, $activationLink));

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Silakan cek email untuk aktivasi akun.');
    }

    public function showLogin()
    {
        if (Auth::check()) return redirect()->route('dashboard');
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate(['email'=>'required|email','password'=>'required']);

        if (Auth::attempt($request->only('email','password'))) {
            $user = Auth::user();
            if (!$user->is_active) {
                Auth::logout();
                return back()->with('error','Akun Anda belum aktif. Silakan cek email.');
            }
            return redirect()->route('dashboard')->with('success','Login berhasil! Selamat datang kembali.');
        }

        return back()->with('error','Email atau password salah.');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success','Anda telah logout.');
    }

    
    // --- AKTIVASI + LOGIN OTOMATIS ---
    public function activateAccount($token)
    {
        $user = User::where('activation_token', $token)->first();

        if (!$user) {
            return redirect()->route('login')->with('error','Token aktivasi tidak valid.');
        }

        $user->is_active = 1;
        $user->activation_token = null;
        $user->save();

        // Login otomatis
        Auth::login($user);

        return redirect()->route('dashboard')->with('success','Akun berhasil diaktifkan dan login otomatis!');
    }
}