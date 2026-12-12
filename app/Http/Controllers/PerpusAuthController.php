<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PerpusAuthController extends Controller
{
    // Menampilkan halaman registrasi
    public function register()
    {
        return view('perpus_register');
    }

    // Proses registrasi pengguna
    public function simpanRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:pustakawan,anggota',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect('/perpus/login')
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Menampilkan halaman login
    public function login()
    {
        return view('perpus_login');
    }

    // Proses login pengguna
    public function cekLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        $passwordBenar = false;

        // Memeriksa password bcrypt
        if (
            str_starts_with($user->password, '$2y$') ||
            str_starts_with($user->password, '$2a$')
        ) {
            $passwordBenar = Hash::check(
                $credentials['password'],
                $user->password
            );
        }

        // Memeriksa password lama dengan format MD5
        elseif (
            strlen($user->password) === 32 &&
            ctype_xdigit($user->password)
        ) {
            $passwordBenar = hash_equals(
                strtolower($user->password),
                md5($credentials['password'])
            );

            // Jika benar, ubah password lama menjadi bcrypt
            if ($passwordBenar) {
                $user->password = Hash::make(
                    $credentials['password']
                );

                $user->save();
            }
        }

        if ($passwordBenar) {
            Auth::login($user);

            $request->session()->regenerate();

            return redirect('/perpus/dashboard')
                ->with('success', 'Login berhasil. Selamat datang!');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/perpus/login')
            ->with('success', 'Anda berhasil logout.');
    }
}
