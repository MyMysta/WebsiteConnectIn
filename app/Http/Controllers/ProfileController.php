<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Menampilkan halaman edit profil
    public function edit()
    {
        // Hindari menyimpan URL edit profil itu sendiri ke session
        $previousUrl = url()->previous();
        if (!str_contains($previousUrl, 'profile/edit')) {
            session(['url_sebelumnya' => $previousUrl]);
        }
        
        $user = Auth::user();
        return view('edit_profil', compact('user'));
    }

    // Memproses update data profil
    public function update(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'fakultas'    => 'required|string|max:255',
            'prodi'       => 'required|string|max:255',
            'angkatan'    => 'required|string|max:4',
            'skill'       => 'required|string',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'name'       => $request->name,
            'fakultas'   => $request->fakultas,
            'prodi'      => $request->prodi,
            'angkatan'   => $request->angkatan,
            'skill'      => $request->skill,
            'updated_at' => now(),
        ];

        if ($request->hasFile('foto_profil')) {
            if (Auth::user()->foto_profil) {
                Storage::disk('public')->delete(Auth::user()->foto_profil);
            }
            $path = $request->file('foto_profil')->store('profile_photos', 'public');
            $data['foto_profil'] = $path;
        }

        DB::table('users')
            ->where('id', Auth::id())
            ->update($data);

        // LOGIKA REDIRECT YANG DIPERBAIKI:
        // Jika ada session url_sebelumnya, gunakan itu. Jika tidak, kembali ke home.
        $tujuan = session()->pull('url_sebelumnya', route('home'));

        return redirect($tujuan)->with('success', 'Profil berhasil diperbarui!');
    }

    // Fungsi Upgrade ke Akun Pro
    public function upgradePro()
    {
        DB::table('users')
            ->where('id', Auth::id())
            ->update([
                'is_pro'     => true,
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Selamat! Akun Anda sekarang telah menjadi Akun Pro.');
    }
}