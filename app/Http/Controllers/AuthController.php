<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Socialite;

class AuthController extends Controller
{
    public function indexRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        //Validasi
        $data = $request->validate(
            [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:6',
            ],
            [
                'name.required' => 'Nama wajib diisi.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah terdaftar.',
                'password.required' => 'Password wajib diisi.',
                'password.min' => 'Password minimal 6 karakter.',
            ],
        );

        // Simpan user baru
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'petugas',
        ]);

        return redirect()
            ->route('register')
            ->with('register_success', [
                'message' => 'Registrasi berhasil. Silahkan Login.',
                'icon' => 'success',
                'redirect' => route('login'),
                'delay' => 1300,
            ]);
    }

    public function indexLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validasi
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            return redirect()
                ->route('login')
                ->with('login_success', [
                    'message' => 'Login berhasil',
                    'icon' => 'success',
                    'redirect' => route('dashboard'),
                    'delay' => 1300,
                ]);
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password salah',
            ])
            ->withInput();
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Cari user berdasarkan email
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                return redirect()->route('login')->with('error', 'Akun tidak terdaftar, hubungi admin');
            }

            Auth::login($user);

            return redirect('login')->with('login_success', [
                'message' => 'Login berhasil',
                'icon' => 'success',
                'redirect' => 'dashboard',
                'delay' => 1300,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Login Google gagal');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('dashboard')
            ->with('logout_success', [
                'message' => 'Logout berhasil',
                'icon' => 'success',
                'redirect' => route('login'),
                'delay' => 1300,
            ]);
    }
}
