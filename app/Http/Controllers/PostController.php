<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');

        $query = DB::table('posts')
            ->join('users', 'posts.user_id', '=', 'users.id')
            ->select(
                'posts.*', 
                'users.name as author_name', 
                'users.fakultas', 
                'users.prodi',
                'users.angkatan' 
            )
            ->latest('posts.created_at');

        // searchbar
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('posts.judul', 'like', "%{$search}%")
                  ->orWhere('posts.deskripsi', 'like', "%{$search}%");
            });
        }

        // Filter
        if ($category && $category !== 'Semua') {
            $query->where('posts.kategori', $category);
        }

        $posts = $query->get();

        // rute ke view
        return view('index', compact('posts', 'search', 'category'));
    }

    public function create()
    {
        return view('tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'      => 'required',
            'deskripsi'  => 'required',
            'kategori'   => 'required',
            'skill_tags' => 'required',
            'link'       => 'nullable|url',
        ]);

        DB::table('posts')->insert([
            'user_id'    => Auth::id(),
            'kategori'   => $request->kategori,
            'judul'      => $request->judul,
            'deskripsi'  => $request->deskripsi,
            'skill_tags' => $request->skill_tags,
            'link'       => $request->link,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/')->with('success', 'Postingan berhasil ditambahkan!');
    }

    public function edit(Request $request)
    {
        $id = $request->query('id');
        $post = DB::table('posts')->where('id', $id)->first();
        
        if (!$post || $post->user_id !== Auth::id()) {
            return redirect('/')->with('error', 'Anda tidak memiliki izin untuk mengedit postingan ini!');
        }
        
        return view('edit', compact('post'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'judul'      => 'required',
            'deskripsi'  => 'required',
            'kategori'   => 'required',
            'skill_tags' => 'required',
            'link'       => 'nullable|url',
        ]);

        DB::table('posts')->where('id', $request->id)->update([
            'judul'      => $request->judul,
            'deskripsi'  => $request->deskripsi,
            'kategori'   => $request->kategori,
            'skill_tags' => $request->skill_tags,
            'link'       => $request->link,
            'updated_at' => now(),
        ]);

        return redirect('/')->with('success', 'Postingan berhasil diperbarui!');
    }

    public function destroy(Request $request)
    {
        $id = $request->query('id');
        $post = DB::table('posts')->where('id', $id)->first();

        if ($post && $post->user_id === Auth::id()) {
            DB::table('posts')->where('id', $id)->delete();
            return redirect('/')->with('success', 'Postingan berhasil dihapus!');
        }

        return redirect('/')->with('error', 'Gagal menghapus postingan!');
    }
}