<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; // Penting untuk menangani file

class ProfileController extends Controller
{
    // Menampilkan halaman edit profil
    public function edit()
    {
        $user = Auth::user();
        return view('edit_profil', compact('user'));
    }

    // Memproses update data profil
    public function update(Request $request)
    {
        // Validasi input termasuk field baru
        $request->validate([
            'fakultas'    => 'required|string|max:255',
            'prodi'       => 'required|string|max:255',
            'angkatan'    => 'required|string|max:4',
            'skill'       => 'required|string',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Siapkan data yang akan diupdate
        $data = [
            'fakultas'   => $request->fakultas,
            'prodi'      => $request->prodi,
            'angkatan'   => $request->angkatan,
            'skill'      => $request->skill,
            'updated_at' => now(),
        ];

        // Jika user mengunggah foto baru
        if ($request->hasFile('foto_profil')) {
            // Hapus foto lama jika ada
            if (Auth::user()->foto_profil) {
                Storage::disk('public')->delete(Auth::user()->foto_profil);
            }
            // Simpan foto baru ke folder 'profile_photos' di dalam storage/app/public
            $path = $request->file('foto_profil')->store('profile_photos', 'public');
            $data['foto_profil'] = $path;
        }

        // Jalankan update
        DB::table('users')
            ->where('id', Auth::id())
            ->update($data);

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui!');
    }

    // Fungsi Baru: Upgrade ke Akun Pro
    public function upgradePro()
    {
        // Update kolom is_pro menjadi true
        DB::table('users')
            ->where('id', Auth::id())
            ->update([
                'is_pro'     => true,
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Selamat! Akun Anda sekarang telah menjadi Akun Pro.');
    }
}