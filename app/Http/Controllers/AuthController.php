<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Demo credentials (nanti diganti dengan database)
        $demoCredentials = [
            'admin' => 'password123',
            'user' => 'password123'
        ];

        // Cek username dan password
        $username = $request->username;
        $password = $request->password;

        if (array_key_exists($username, $demoCredentials) &&
            $demoCredentials[$username] === $password) {

            // Set session berdasarkan role
            session([
                'user_role' => $username,
                'user_name' => $username === 'admin' ? 'Administrator' : 'Demo User'
            ]);

            // Redirect berdasarkan role
            if ($username === 'admin') {
                return redirect('/admin/dashboard');
            } else {
                return redirect('/dashboard');
            }
        }

        // Jika login gagal
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

    /**
     * Show registration form
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'full_name' => 'required|string|min:3|max:100',
            'username' => 'required|string|min:3|max:50|unique:users,username',
            'password' => 'required|string|min:8|confirmed',
            'phone_number' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'terms' => 'accepted',
        ]);

        // Simpan ke session (nanti diganti dengan database)
        session([
            'user_role' => 'user',
            'user_name' => $validated['full_name'],
            'user_username' => $validated['username'],
            'user_phone' => $validated['phone_number'],
            'user_address' => $validated['address']
        ]);

        // Redirect ke dashboard dengan pesan sukses
        return redirect('/dashboard')->with('success', 'Registrasi berhasil! Selamat datang ' . $validated['full_name']);
    }

    /**
     * Show forgot password form
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle forgot password request
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // Simulasi pengiriman email (nanti implementasi sebenarnya)
        return back()->with('status', 'Link reset password telah dikirim ke email Anda!');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        // Hapus semua session
        session()->flush();

        // Redirect ke halaman login dengan pesan
        return redirect('/login')->with('success', 'Anda telah logout.');
    }
}
