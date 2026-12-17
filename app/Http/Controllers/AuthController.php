<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login admin dan pelanggan
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($user->role === 'customer') {
                return redirect()->route('pelanggan.voucher.index');
            }

            Auth::logout();

            return back()->withErrors([
                'email' => 'Role akun tidak dikenali.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    // Menampilkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses register pelanggan
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        try {
            $user = DB::transaction(function () use ($validated) {

                // Membuat akun pengguna
                $user = User::create([
                    'name' => $validated['nama'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'customer',
                    'phone' => $validated['no_telepon'],
                    'address' => $validated['alamat'],
                ]);

                // Membuat profil pelanggan
                Pelanggan::create([
                    'user_id' => $user->id,
                    'nama' => $validated['nama'],
                    'no_telepon' => $validated['no_telepon'],
                    'alamat' => $validated['alamat'],
                ]);

                return $user;
            });

            // Login otomatis setelah register
            Auth::login($user);

            $request->session()->regenerate();

            return redirect()
                ->route('pelanggan.voucher.index')
                ->with('success', 'Registrasi berhasil! Selamat datang di Myla Snack.');

        } catch (\Throwable $e) {

            report($e);

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors([
                    'email' => 'Pendaftaran gagal. Silakan periksa kembali data Anda.',
                ]);
        }
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
