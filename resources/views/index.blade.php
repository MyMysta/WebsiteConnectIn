<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | CONNECT.IN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-[#F0F7FF]">

    <nav class="bg-white px-6 py-4 shadow-sm border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h2 class="font-black text-2xl tracking-tighter text-[#4A90D9]">CONNECT.IN</h2>
            <div class="relative flex items-center gap-8">
                <a href="{{ url('/') }}" class="text-sm font-bold text-[#4A90D9]">Cari Partner</a>
                <a href="{{ url('competitions') }}" class="text-sm font-bold text-[#1A2E42] hover:text-[#4A90D9]">Lomba</a>
                <div class="flex items-center gap-4 border-l pl-8 border-slate-100">
                    @auth
                        <div class="relative inline-block">
                            @if(auth()->user()->foto_profil)
                                <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" 
                                     alt="Foto Profil" 
                                     class="w-10 h-10 rounded-full object-cover border border-slate-200">
                            @else
                                <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-slate-500">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                            @endif

                            {{-- Ganti 'is_pro' sesuai dengan nama kolom di database Anda --}}
                            @if(auth()->user()->is_pro) 
                                <div class="absolute -top-1 -right-1 bg-yellow-400 text-white rounded-full p-0.5 border-2 border-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <a href="{{ route('profile.edit') }}" class="text-xs font-bold text-[#4A90D9] underline">Edit Profil</a>
                        <span class="text-xs font-bold text-slate-700 uppercase">Halo, {{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-red-50 text-red-500 rounded-xl font-bold text-xs hover:bg-red-500 hover:text-white">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-[#1A2E42]">Login</a>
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
                <h1 class="text-4xl font-black text-slate-900 mb-2">Cari Partner Kolaborasi</h1>
                <p class="text-slate-500 font-medium">Kolaborasi antar fakultas untuk proyek, lomba, dan inovasi.</p>
            </div>
            <a href="{{ url('tambah') }}" class="px-6 py-3 bg-[#4A90D9] text-white rounded-xl font-bold hover:bg-[#357ABD] transition-all flex items-center gap-2">
                Cari Partner Baru
            </a>
        </div>

        <form action="{{ url('/') }}" method="GET" class="mb-10 flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Cari judul atau deskripsi..." 
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4A90D9] outline-none">
            </div>
            <div class="w-full md:w-48">
                <select name="category" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4A90D9] outline-none text-slate-600">
                    <option value="Semua">Semua Kategori</option>
                    <option value="Proyek" {{ request('category') == 'Proyek' ? 'selected' : '' }}>Proyek</option>
                    <option value="Lomba" {{ request('category') == 'Lomba' ? 'selected' : '' }}>Lomba</option>
                    <option value="Inovasi" {{ request('category') == 'Inovasi' ? 'selected' : '' }}>Inovasi</option>
                </select>
            </div>
            <button type="submit" class="px-6 py-3 bg-[#4A90D9] text-white rounded-xl font-bold hover:bg-[#357ABD] transition-all">Filter</button>
            @if(request('search') || request('category'))
                <a href="{{ url('/') }}" class="px-6 py-3 bg-slate-100 text-slate-600 rounded-xl font-bold hover:bg-slate-200 transition-all text-center">Reset</a>
            @endif
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($posts as $post)
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-4">
                        <span class="px-3 py-1 bg-blue-50 text-[#4A90D9] text-[10px] font-black uppercase rounded-full">{{ $post->kategori }}</span>
                        
                        @if(isset($post->user_id) && $post->user_id == auth()->id())
                            <div class="flex gap-3">
                                <a href="{{ url('edit?id='.$post->id) }}" class="text-slate-400 hover:text-blue-500 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </a>
                                <form action="{{ url('delete?id='.$post->id) }}" method="POST" id="form-hapus-{{ $post->id }}">
                                    @csrf
                                    <button type="button" onclick="konfirmasiHapus('{{ $post->id }}')" class="text-slate-400 hover:text-red-500 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                    
                    <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $post->judul }}</h3>
                    <p class="text-slate-600 text-sm mb-4 line-clamp-3">{{ $post->deskripsi }}</p>

                    @if(!empty($post->link))
                        <div class="mb-4">
                            <a href="{{ $post->link }}" target="_blank" class="text-xs font-bold text-[#4A90D9] hover:underline flex items-center gap-1">
                                🔗 Kunjungi Link
                            </a>
                        </div>
                    @endif
                    
                    <div class="pt-4 border-t border-slate-50">
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Oleh: {{ $post->author_name }}</span>
                        <span class="text-[10px] font-bold text-slate-500 block">
                            {{ !empty($post->fakultas) ? $post->fakultas : 'Fakultas tidak diatur' }} | 
                            {{ !empty($post->prodi) ? $post->prodi : 'Prodi tidak diatur' }} |
                            Angkatan {{ !empty($post->angkatan) ? $post->angkatan : '-' }}
                        </span>
                        <div class="text-[10px] font-bold text-[#4A90D9] mt-2">{{ $post->skill_tags }}</div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center text-slate-400 font-bold">Tidak ada postingan yang ditemukan.</div>
            @endforelse
        </div>
    </div>

    <script>
        function konfirmasiHapus(id) {
            Swal.fire({ 
                title: 'Hapus Postingan?', 
                text: "Tindakan ini tidak dapat dibatalkan!",
                icon: 'warning', 
                showCancelButton: true, 
                confirmButtonColor: '#ef4444', 
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!' 
            }).then((result) => {
                if (result.isConfirmed) { document.getElementById('form-hapus-' + id).submit(); }
            })
        }
    </script>
</body>
</html>