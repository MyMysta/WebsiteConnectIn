<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lomba | CONNECT.IN</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F0F7FF]">

    <nav class="bg-white px-4 md:px-6 py-4 shadow-sm border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-4">
            <h2 class="font-black text-xl md:text-2xl tracking-tighter text-[#4A90D9]">CONNECT.IN</h2>
            
            <div class="flex items-center gap-4 md:gap-8">
                <a href="{{ url('/') }}" class="text-xs md:text-sm font-bold text-[#1A2E42] hover:text-[#4A90D9]">Cari Partner</a>
                <a href="{{ url('competitions') }}" class="text-xs md:text-sm font-bold text-[#4A90D9]">Lomba</a>
                <!-- TOMBOL STATS DITAMBAHKAN DI BAWAH INI -->
                <a href="{{ route('stats.index') }}" class="text-xs md:text-sm font-bold text-[#1A2E42] hover:text-[#4A90D9]">Stats</a>
                
                <div class="flex items-center gap-3 md:gap-4 border-l pl-4 md:pl-8 border-slate-100">
                    @auth
                        <img src="{{ auth()->user()->foto_profil ? asset('storage/' . auth()->user()->foto_profil) : 'https://ui-avatars.com/api/?name='.auth()->user()->name }}" class="w-10 h-10 rounded-full object-cover border border-slate-200">
                        
                        <div class="hidden md:flex flex-col">
                            <div class="flex items-center gap-1">
                                <span class="text-xs font-bold text-slate-800 uppercase">{{ auth()->user()->name }}</span>
                                @if(auth()->user()->is_pro)
                                    <span class="text-yellow-400" title="Pro Member">
                                        <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    </span>
                                @endif
                            </div>
                            <a href="{{ route('profile.edit') }}" class="text-[10px] font-bold text-[#4A90D9] underline">Edit Profil</a>
                        </div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-red-50 text-red-500 rounded-xl font-bold text-xs hover:bg-red-500 hover:text-white transition-all">Logout</button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 md:px-6 py-8">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-100 text-green-700 font-bold border border-green-200">{{ session('success') }}</div>
        @endif

        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-4">
            <div>
                <h1 class="text-2xl md:text-4xl font-black text-slate-900 mb-2">Daftar Lomba</h1>
                <p class="text-sm text-slate-500 font-medium">Informasi kompetisi terbaru dan pendaftaran.</p>
            </div>
            <a href="{{ url('tambah-lomba') }}" class="w-full md:w-auto px-6 py-3 bg-[#4A90D9] text-white rounded-xl font-bold hover:bg-[#357ABD] transition-all flex items-center justify-center gap-2">
                Posting Lomba Baru
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($competitions as $lomba)
                <div class="bg-white p-5 rounded-2xl shadow-sm border {{ $lomba->is_featured ? 'border-2 border-yellow-400' : 'border-slate-100' }} flex flex-col hover:shadow-md transition-shadow relative">
                    
                    @if($lomba->is_featured)
                        <div class="absolute top-4 left-4 bg-yellow-400 text-white text-[9px] font-black px-2 py-1 rounded-full uppercase z-10">Lomba Utama</div>
                    @endif

                    @if(auth()->check() && $lomba->user_id == auth()->id())
                        <div class="absolute top-4 right-4 flex flex-col gap-2 z-10">
                            <form action="{{ route('toggle.featured', $lomba->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="{{ $lomba->is_featured ? 'bg-orange-50 text-orange-600' : 'bg-yellow-50 text-yellow-600' }} px-2 py-1 rounded-lg text-[9px] font-bold hover:opacity-80">
                                    {{ $lomba->is_featured ? 'BATAL UTAMA' : 'JADIKAN UTAMA' }}
                                </button>
                            </form>
                            <div class="flex gap-1">
                                <a href="{{ url('edit-lomba/'.$lomba->id) }}" class="bg-blue-50 text-blue-600 px-2 py-1 rounded-lg text-[9px] font-bold">EDIT</a>
                                <form action="{{ url('delete-lomba/'.$lomba->id) }}" method="POST" onsubmit="return confirm('Hapus?')">
                                    @csrf
                                    <button type="submit" class="bg-red-50 text-red-600 px-2 py-1 rounded-lg text-[9px] font-bold">HAPUS</button>
                                </form>
                            </div>
                        </div>
                    @endif

                    <div class="mb-4">
                        @if($lomba->poster)
                            <img src="{{ asset('storage/' . $lomba->poster) }}" class="w-full h-40 object-cover rounded-xl" alt="Lomba">
                        @else
                            <div class="w-full h-40 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 text-[10px]">No Poster</div>
                        @endif
                    </div>
                    
                    <h3 class="text-base font-bold text-slate-900 mb-2">{{ $lomba->nama_lomba }}</h3>
                    <p class="text-slate-600 text-xs mb-4 flex-grow line-clamp-3">{{ $lomba->deskripsi }}</p>

                    <div class="pt-4 border-t border-slate-50 mt-auto">
                        @if($lomba->user)
                            <p class="text-[9px] font-bold text-slate-400 uppercase">OLEH: {{ strtoupper($lomba->user->name) }}</p>
                            <p class="text-[9px] font-medium text-slate-500 mb-2 truncate">{{ $lomba->user->fakultas }} | {{ $lomba->user->prodi }}</p>
                        @endif
                        <a href="{{ $lomba->link }}" target="_blank" class="block w-full text-center py-2 bg-slate-50 text-slate-600 rounded-lg font-bold text-[10px] hover:bg-[#4A90D9] hover:text-white transition-all">
                            Lihat Detail/Daftar
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center text-slate-400 font-bold">Belum ada lomba yang tersedia.</div>
            @endforelse
        </div>
    </div>
</body>
</html>