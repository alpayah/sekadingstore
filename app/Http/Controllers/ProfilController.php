<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ProfilController extends Controller
{
    public function index()
    {
        if (!session('user_id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        $user = User::find(session('user_id'));

        return view('profil', ['user' => $user]);
    }

    public function update(Request $request)
    {
        if (!session('user_id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
        ]);

        $user = User::find(session('user_id'));

        // cek email dipakai user lain atau tidak
        $cek = User::where('email', $request->email)->where('id', '!=', $user->id)->first();
        if ($cek != null) {
            return redirect('/profil')->with('error', 'Email sudah dipakai user lain');
        }

        // password hanya diganti kalau diisi
        if ($request->password_baru != '') {
            if (!Hash::check($request->password_lama, $user->password)) {
                return redirect('/profil')->with('error', 'Password lama salah');
            }
            if (strlen($request->password_baru) < 6) {
                return redirect('/profil')->with('error', 'Password baru minimal 6 karakter');
            }
            $user->password = Hash::make($request->password_baru);
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        // update session juga supaya nama di navbar ikut berubah
        session(['nama' => $user->name]);

        return redirect('/profil')->with('sukses', 'Profil berhasil diperbarui');
    }
}
