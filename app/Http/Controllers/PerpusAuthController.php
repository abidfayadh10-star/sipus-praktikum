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
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:pustakawan,anggota'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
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
        // Validasi input sebelum diproses
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        // Menggunakan Eloquent agar parameter query diikat secara aman
        $user = User::query()
            ->where('email', $credentials['email'])
            ->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        $passwordBenar = false;

        // Memeriksa password dengan format bcrypt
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

            // Migrasi password MD5 menjadi bcrypt
            if ($passwordBenar) {
                $user->password = Hash::make(
                    $credentials['password']
                );

                $user->save();
            }
        }

        // Jika password benar
        if ($passwordBenar) {
            Auth::login($user);

            // Memperbarui session untuk mencegah session fixation
            $request->session()->regenerate();

            return redirect('/perpus/dashboard')
                ->with('success', 'Login berhasil. Selamat datang!');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Proses logout pengguna
    public function logout(Request $request)
    {
        Auth::logout();

        // Menghapus session lama dan membuat token baru
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/perpus/login')
            ->with('success', 'Anda berhasil logout.');
    }
}
