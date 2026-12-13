<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Tampilkan formulir login.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'customer') {
                return redirect()->route('catalog.index');
            }
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi login (mendukung Username atau Email).
     */
    public function login(Request $request)
    {
        $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required'    => 'Username atau email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = trim($request->input('login'));
        $password = $request->input('password');
        $remember = $request->boolean('remember');

        // Cek apakah input berupa email atau username
        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $fieldType => $loginInput,
            'password'  => $password,
        ];

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->role === 'customer') {
                return redirect()->route('catalog.index')
                    ->with('success', 'Selamat datang di KickVault, ' . $user->name . '! Silakan jelajahi katalog sepatu favorit Anda.');
            }

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Selamat datang kembali, ' . ($user->username ?: $user->name) . ' (' . strtoupper($user->role) . ')!');
        }

        // Jika login dengan username gagal, coba cari user berdasarkan name/email sebagai fallback
        $fallbackUser = User::where('email', $loginInput)->orWhere('username', $loginInput)->first();
        if ($fallbackUser && Hash::check($password, $fallbackUser->password)) {
            Auth::login($fallbackUser, $remember);
            $request->session()->regenerate();

            if ($fallbackUser->role === 'customer') {
                return redirect()->route('catalog.index')
                    ->with('success', 'Selamat datang di KickVault, ' . $fallbackUser->name . '!');
            }

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Selamat datang kembali, ' . ($fallbackUser->username ?: $fallbackUser->name) . ' (' . strtoupper($fallbackUser->role) . ')!');
        }

        return back()->withErrors([
            'login' => 'Kredensial username/email atau password yang Anda masukkan tidak valid.',
        ])->onlyInput('login');
    }

    /**
     * Tampilkan formulir pendaftaran akun customer baru.
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('catalog.index');
        }

        return view('auth.register');
    }

    /**
     * Simpan pendaftaran akun customer baru.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'min:2', 'max:100'],
            'email'    => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'name.min'           => 'Nama lengkap minimal 2 karakter.',
            'email.required'     => 'Alamat email wajib diisi.',
            'email.email'        => 'Format alamat email tidak valid.',
            'email.unique'       => 'Alamat email ini sudah terdaftar. Silakan gunakan email lain atau login.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal harus 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        // Buat username dari email jika tidak ada
        $baseUsername = Str::slug(explode('@', $validated['email'])[0], '_');
        $username = $baseUsername;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        $user = User::create([
            'name'     => $validated['name'],
            'username' => $username,
            'email'    => strtolower($validated['email']),
            'password' => Hash::make($validated['password']),
            'role'     => 'customer', // Wajib role customer
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('catalog.index')
            ->with('success', "Pendaftaran berhasil! Selamat datang di KickVault, {$user->name}. Selamat berbelanja!");
    }

    /**
     * Logout dari sistem.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem KickVault.');
    }
}
