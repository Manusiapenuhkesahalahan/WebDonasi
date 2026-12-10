<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\PeranRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->arahkan();
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($cred, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        LogAktivitas::catat('Login', 'Auth', Auth::user()->isAdmin() ? 'Admin berhasil login' : 'Donatur berhasil login');

        if (Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->intended(route('donatur.dashboard'))->with('success', 'Selamat datang kembali, '.Auth::user()->nama.'!');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->arahkan();
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $v = $request->validate([
            'nama'       => 'required|max:100',
            'email'      => 'required|email|max:100|unique:pengguna,email',
            'no_telepon' => 'nullable|max:15',
            'password'   => 'required|min:8|confirmed',
        ]);

        $peran = PeranRole::where('nama_peran', 'donatur')->firstOrFail();
        $user  = User::create($v + ['peran_id' => $peran->id]);

        Auth::login($user);
        $request->session()->regenerate();

        LogAktivitas::catat('Registrasi', 'Auth', 'Donatur baru mendaftar');

        return redirect()->intended(route('donatur.dashboard'))
            ->with('success', 'Akun berhasil dibuat. Selamat datang, '.$user->nama.'!');
    }

    public function logout(Request $request)
    {
        LogAktivitas::catat('Logout', 'Auth', 'Pengguna keluar dari sistem');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('success', 'Anda sudah keluar.');
    }

    private function arahkan()
    {
        return Auth::user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('donatur.dashboard');
    }
}
