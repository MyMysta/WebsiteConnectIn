<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CompetitionController extends Controller
{
    public function index()
    {
        // Lomba diurutkan: yang is_featured (1) tampil duluan, baru berdasarkan waktu terbaru
        $competitions = DB::table('competitions')
            ->orderBy('is_featured', 'desc')
            ->latest()
            ->get();
        return view('competitions', compact('competitions'));
    }

    public function create()
    {
        return view('tambah_lomba');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lomba' => 'required',
            'deskripsi'  => 'required',
            'poster'     => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'link'       => 'required|url',
        ]);

        $posterPath = $request->file('poster')->store('posters', 'public');

        // Logika sederhana: Hanya user tertentu atau kondisi tertentu yang bisa set is_featured
        // Di sini kita set default false, nanti bisa ditambah kondisi if(Auth::user()->is_pro)
        DB::table('competitions')->insert([
            'user_id'    => Auth::id(),
            'nama_lomba' => $request->nama_lomba,
            'deskripsi'  => $request->deskripsi,
            'poster'     => $posterPath,
            'link'       => $request->link,
            'is_featured'=> false, 
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('competitions')->with('success', 'Lomba berhasil diposting!');
    }

    public function edit($id)
    {
        $lomba = DB::table('competitions')->where('id', $id)->first();
        if ($lomba->user_id !== Auth::id()) {
            return redirect('competitions')->with('error', 'Anda tidak memiliki akses.');
        }
        return view('edit_lomba', compact('lomba'));
    }

    public function update(Request $request, $id)
    {
        $lomba = DB::table('competitions')->where('id', $id)->first();

        $request->validate([
            'nama_lomba' => 'required',
            'deskripsi'  => 'required',
            'poster'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'link'       => 'required|url',
        ]);

        $data = [
            'nama_lomba' => $request->nama_lomba,
            'deskripsi'  => $request->deskripsi,
            'link'       => $request->link,
            'updated_at' => now(),
        ];

        if ($request->hasFile('poster')) {
            Storage::disk('public')->delete($lomba->poster);
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        DB::table('competitions')->where('id', $id)->update($data);

        return redirect('competitions')->with('success', 'Lomba berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $lomba = DB::table('competitions')->where('id', $id)->first();
        Storage::disk('public')->delete($lomba->poster);
        DB::table('competitions')->where('id', $id)->delete();

        return redirect('competitions')->with('success', 'Lomba berhasil dihapus!');
    }
}