<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function halamanLogin()
    {
        // kalau sudah login tidak perlu login lagi
        if (session('user_id')) {
            if (session('role') == 'admin') {
                return redirect('/admin');
            } else {
                return redirect('/');
            }
        }

        return view('auth.login');
    }

    public function prosesLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // cari user berdasarkan email
        $user = User::where('email', $request->email)->first();

        // email tidak ada atau password salah
        if ($user == null || !Hash::check($request->password, $user->password)) {
            return redirect('/login')->with('error', 'Email atau password salah!');
        }

        // buat session baru supaya aman
        $request->session()->regenerate();

        // simpan data user ke session
        session(['user_id' => $user->id]);
        session(['nama' => $user->name]);
        session(['role' => $user->role]);

        // arahkan sesuai role
        if ($user->role == 'admin') {
            return redirect('/admin');
        } else {
            return redirect('/');
        }
    }

    public function halamanRegister()
    {
        if (session('user_id')) {
            return redirect('/');
        }

        return view('auth.register');
    }

    public function prosesRegister(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // cek email sudah dipakai atau belum
        $cek = User::where('email', $request->email)->first();
        if ($cek != null) {
            return redirect('/register')->withInput()->with('error', 'Email sudah terdaftar!');
        }

        if ($request->password != $request->password2) {
            return redirect('/register')->withInput()->with('error', 'Konfirmasi password tidak sama!');
        }

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = 'pengunjung'; // yang daftar lewat register pasti pengunjung
        $user->save();

        return redirect('/login')->with('sukses', 'Registrasi berhasil, silakan login');
    }

    public function logout(Request $request)
    {
        // hapus semua data session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('sukses', 'Anda sudah logout');
    }
}
