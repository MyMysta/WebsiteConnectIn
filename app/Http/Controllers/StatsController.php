<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function index()
    {
        //  Data Fakultas
        $fakultasData = User::select('fakultas', DB::raw('count(*) as total'))
            ->whereNotNull('fakultas')
            ->groupBy('fakultas')
            ->pluck('total', 'fakultas');

        //  Data Program Studi
        $prodiData = User::select('prodi', DB::raw('count(*) as total'))
            ->whereNotNull('prodi')
            ->groupBy('prodi')
            ->pluck('total', 'prodi');

        //  Data Angkatan
        $angkatanData = User::select('angkatan', DB::raw('count(*) as total'))
            ->whereNotNull('angkatan')
            ->groupBy('angkatan')
            ->orderBy('angkatan', 'desc')
            ->pluck('total', 'angkatan');

        return view('stats', compact('fakultasData', 'prodiData', 'angkatanData'));
    }
}