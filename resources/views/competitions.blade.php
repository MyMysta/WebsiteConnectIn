<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lomba | CONNECT.IN</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F0F7FF]">

    <nav class="bg-white px-6 py-4 shadow-sm border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h2 class="font-black text-2xl tracking-tighter text-[#4A90D9]">CONNECT.IN</h2>
            <div class="relative flex items-center gap-8">
                <a href="{{ url('/') }}" class="text-sm font-bold text-[#1A2E42] hover:text-[#4A90D9]">Cari Partner</a>
                <a href="{{ url('competitions') }}" class="text-sm font-bold text-[#4A90D9]">Lomba</a>
                <div class="flex items-center gap-4 border-l pl-8 border-slate-100">
                    @auth
                        <div class="relative inline-block">
                            @if(auth()->user()->foto_profil)
                                <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" class="w-10 h-10 rounded-full object-cover border border-slate-200">
                            @else
                                <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-slate-500">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                            @endif

                            @if(auth()->user()->is_pro) 
                                <div class="absolute -top-1 -right-1 bg-yellow-400 text-white rounded-full p-0.5 border-2 border-white shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        
                        <div class="flex flex-col items-end">
                            <span class="text-xs font-bold text-slate-700 uppercase">Halo, {{ auth()->user()->name }}</span>
                            <div class="flex gap-2">
                                @if(!auth()->user()->is_pro)
                                    <form action="{{ route('upgrade.pro') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-[10px] font-bold text-yellow-500 hover:text-yellow-700 underline">UPGRADE PRO</button>
                                    </form>
                                @endif
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-[10px] font-bold text-red-500 hover:text-red-700 underline">LOGOUT</button>
                                </form>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-10">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-100 text-green-700 font-bold border border-green-200">{{ session('success') }}</div>
        @endif

        <div class="flex justify-between items-end mb-10">
            <div>
                <h1 class="text-4xl font-black text-slate-900 mb-2">Daftar Lomba</h1>
                <p class="text-slate-500 font-medium">Informasi kompetisi terbaru dan pendaftaran.</p>
            </div>
            <a href="{{ url('tambah-lomba') }}" class="px-6 py-3 bg-[#4A90D9] text-white rounded-xl font-bold hover:bg-[#357ABD] transition-all">
                Posting Lomba Baru
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($competitions as $lomba)
                <div class="bg-white p-6 rounded-2xl shadow-sm border {{ $lomba->is_featured ? 'border-2 border-yellow-400' : 'border-slate-100' }} hover:shadow-md transition-shadow relative">
                    
                    @if($lomba->is_featured)
                        <div class="absolute top-4 left-4 bg-yellow-400 text-white text-[9px] font-black px-2 py-1 rounded-full uppercase z-10">
                            Lomba Utama
                        </div>
                    @endif

                    @if(auth()->check() && $lomba->user_id == auth()->id())
                        <div class="absolute top-4 right-4 flex flex-col gap-2 z-10">
                            <form action="{{ route('toggle.featured', $lomba->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="{{ $lomba->is_featured ? 'bg-orange-50 text-orange-600' : 'bg-yellow-50 text-yellow-600' }} px-3 py-1 rounded-lg text-[10px] font-bold hover:opacity-80">
                                    {{ $lomba->is_featured ? 'BATAL UTAMA' : 'JADIKAN UTAMA' }}
                                </button>
                            </form>

                            <div class="flex gap-2">
                                <a href="{{ url('edit-lomba/'.$lomba->id) }}" class="bg-blue-50 text-blue-600 px-3 py-1 rounded-lg text-[10px] font-bold hover:bg-blue-100">EDIT</a>
                                <form action="{{ url('delete-lomba/'.$lomba->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus lomba ini?')">
                                    @csrf
                                    <button type="submit" class="bg-red-50 text-red-600 px-3 py-1 rounded-lg text-[10px] font-bold hover:bg-red-100">HAPUS</button>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if($lomba->poster)
                        <img src="{{ asset('storage/' . $lomba->poster) }}" alt="Poster Lomba" class="w-full h-48 object-cover rounded-xl mb-4">
                    @else
                        <div class="w-full h-48 bg-slate-100 rounded-xl mb-4 flex items-center justify-center text-slate-400">Tidak ada poster</div>
                    @endif
                    
                    <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $lomba->nama_lomba }}</h3>
                    <p class="text-slate-600 text-sm mb-4 line-clamp-3">{{ $lomba->deskripsi }}</p>

                    @if($lomba->user)
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            <p class="text-xs text-slate-500 font-bold uppercase">OLEH: {{ strtoupper($lomba->user->name) }}</p>
                            <p class="text-xs text-slate-600 font-medium">
                                {{ $lomba->user->fakultas }} | {{ $lomba->user->prodi }} | Angkatan {{ $lomba->user->angkatan }}
                            </p>
                        </div>
                    @endif

                    <div class="mt-4">
                        <a href="{{ $lomba->link }}" target="_blank" class="text-xs font-bold text-[#4A90D9] underline">Lihat Detail/Daftar</a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center text-slate-400 font-bold">Belum ada info lomba saat ini.</div>
            @endforelse
        </div>
    </div>

</body>
</html>