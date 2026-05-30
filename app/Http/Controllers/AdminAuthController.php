<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    /**
     * Menampilkan form login tunggal.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectUserBasedOnRole(Auth::user());
        }
        
        return view('admin.login');
    }

    /**
     * Menampilkan form registrasi wisatawan.
     */
    public function showRegisterForm()
    {
        if (Auth::check()) {
            return redirect('/');
        }

        return view('admin.register'); 
    }

    /**
     * Memproses pendaftaran user baru.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        Auth::login($user);

        return redirect('/')->with('success', 'Registration successful! Welcome to Nyoman Tour.');
    }

    /**
     * Memproses login untuk semua role (Admin, Guide, User).
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Menggunakan fungsi redirect yang Anda inginkan
            return $this->redirectUserBasedOnRole(Auth::user());
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * FUNGSI TETAP (TIDAK DIRUBAH)
     */
    protected function redirectUserBasedOnRole($user)
    {
        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        } 
        
        if ($user->role === 'guide') {
            return redirect()->intended(route('guide.dashboard'));
        }

        // Tetap diarahkan ke halaman utama sesuai permintaan Anda
        return redirect()->intended('/');
    }

    /**
     * Menangani proses logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully. ');
    }
}