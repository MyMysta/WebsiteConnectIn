<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CompetitionController extends Controller
{
    public function index()
    {
        // Tetap gunakan urutan ini: 
        // 1. is_featured (1 di atas 0)
        // 2. Waktu pembuatan (terbaru di atas)
        $competitions = Competition::with('user')
            ->orderBy('is_featured', 'desc')
            ->orderBy('created_at', 'desc') 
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

        Competition::create([
            'user_id'     => Auth::id(),
            'nama_lomba'  => $request->nama_lomba,
            'deskripsi'   => $request->deskripsi,
            'poster'      => $posterPath,
            'link'        => $request->link,
            'is_featured' => false, // Default postingan baru tidak utama
        ]);

        return redirect('competitions')->with('success', 'Lomba berhasil diposting!');
    }

    public function toggleFeatured($id)
    {
        $lomba = Competition::findOrFail($id);
        
        // Validasi: Hanya pemilik lomba yang bisa mengubah status
        if ($lomba->user_id !== Auth::id()) {
            return redirect('competitions')->with('error', 'Anda tidak memiliki akses.');
        }

        // Jika Anda ingin membatasi fitur hanya untuk akun PRO:
        // if (!Auth::user()->is_pro) {
        //     return redirect('competitions')->with('error', 'Fitur ini hanya untuk member PRO.');
        // }

        $lomba->is_featured = !$lomba->is_featured;
        $lomba->save();

        $pesan = $lomba->is_featured ? 'Lomba berhasil dijadikan Utama!' : 'Status Utama berhasil dihapus.';
        return redirect('competitions')->with('success', $pesan);
    }

    public function edit($id)
    {
        $lomba = Competition::findOrFail($id);
        if ($lomba->user_id !== Auth::id()) {
            return redirect('competitions')->with('error', 'Anda tidak memiliki akses.');
        }
        return view('edit_lomba', compact('lomba'));
    }

    public function update(Request $request, $id)
    {
        $lomba = Competition::findOrFail($id);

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
        ];

        if ($request->hasFile('poster')) {
            Storage::disk('public')->delete($lomba->poster);
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $lomba->update($data);

        return redirect('competitions')->with('success', 'Lomba berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $lomba = Competition::findOrFail($id);
        Storage::disk('public')->delete($lomba->poster);
        $lomba->delete();

        return redirect('competitions')->with('success', 'Lomba berhasil dihapus!');
    }
}