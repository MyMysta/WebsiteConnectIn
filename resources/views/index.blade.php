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

    <nav class="bg-white px-4 md:px-6 py-4 shadow-sm border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-4">
            <h2 class="font-black text-xl md:text-2xl tracking-tighter text-[#4A90D9]">CONNECT.IN</h2>
            
            <div class="flex items-center gap-4 md:gap-6">
                <a href="{{ url('/') }}" class="text-xs md:text-sm font-bold text-[#4A90D9]">Cari Partner</a>
                <a href="{{ url('competitions') }}" class="text-xs md:text-sm font-bold text-[#1A2E42] hover:text-[#4A90D9]">Lomba</a>
                <a href="{{ route('stats.index') }}" class="text-xs md:text-sm font-bold text-[#1A2E42] hover:text-[#4A90D9]">Stats</a>
                
                <div class="flex items-center gap-2 md:gap-4 border-l pl-2 md:pl-6 border-slate-100">
                    @auth
                        <div class="flex items-center gap-2">
                            <img src="{{ auth()->user()->foto_profil ? asset('storage/' . auth()->user()->foto_profil) : 'https://ui-avatars.com/api/?name='.auth()->user()->name }}" class="w-8 h-8 rounded-full object-cover border border-slate-200">
                            <div class="hidden md:block">
                                <div class="flex items-center gap-1">
                                    <p class="text-[10px] font-bold text-slate-700 uppercase">{{ auth()->user()->name }}</p>
                                    @if(auth()->user()->is_pro)
                                        <span class="text-yellow-400" title="Pro Member">
                                            <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        </span>
                                    @endif
                                </div>
                                <a href="{{ route('profile.edit') }}" class="text-[9px] font-bold text-[#4A90D9] underline">Edit Profil</a>
                            </div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-500 rounded-lg font-bold text-[10px] hover:bg-red-500 hover:text-white transition-all">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-xs font-bold text-[#1A2E42]">Login</a>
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
                <h1 class="text-2xl md:text-4xl font-black text-slate-900 mb-2">Cari Partner Kolaborasi</h1>
                <p class="text-sm text-slate-500 font-medium">Kolaborasi antar fakultas untuk proyek, lomba, dan inovasi.</p>
            </div>
            <a href="{{ url('tambah') }}" class="w-full md:w-auto px-6 py-3 bg-[#4A90D9] text-white rounded-xl font-bold hover:bg-[#357ABD] transition-all flex items-center justify-center gap-2">
                Cari Partner Baru
            </a>
        </div>

        <form action="{{ url('/') }}" method="GET" class="mb-8 flex flex-col md:flex-row gap-3">
            <div class="flex-1 relative">
                <input type="text" id="searchInput" name="search" value="{{ request('search') }}" placeholder="Cari judul atau deskripsi..." 
                       class="w-full pl-4 pr-10 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4A90D9] outline-none">
                <button type="button" id="clearSearch" class="{{ request('search') ? '' : 'hidden' }} absolute right-3 top-3 text-slate-400 hover:text-red-500">✕</button>
            </div>
            <select name="category" class="px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4A90D9] outline-none text-slate-600">
                <option value="Semua">Semua Kategori</option>
                <option value="Proyek" {{ request('category') == 'Proyek' ? 'selected' : '' }}>Proyek</option>
                <option value="Lomba" {{ request('category') == 'Lomba' ? 'selected' : '' }}>Lomba</option>
                <option value="Inovasi" {{ request('category') == 'Inovasi' ? 'selected' : '' }}>Inovasi</option>
            </select>
            <button type="submit" class="px-6 py-3 bg-[#4A90D9] text-white rounded-xl font-bold hover:bg-[#357ABD] transition-all">Filter</button>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($posts as $post)
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-4">
                        <span class="px-3 py-1 bg-blue-50 text-[#4A90D9] text-[9px] font-black uppercase rounded-full">{{ $post->kategori }}</span>
                        @if(isset($post->user_id) && $post->user_id == auth()->id())
                            <div class="flex gap-2">
                                <a href="{{ url('edit?id='.$post->id) }}" class="text-slate-400 hover:text-blue-500"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></a>
                                <form action="{{ url('delete?id='.$post->id) }}" method="POST" id="form-hapus-{{ $post->id }}">
                                    @csrf
                                    <button type="button" onclick="konfirmasiHapus('{{ $post->id }}')" class="text-slate-400 hover:text-red-500"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                </form>
                            </div>
                        @endif
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $post->judul }}</h3>
                    <p class="text-slate-600 text-sm mb-4 flex-grow">{{ Str::limit($post->deskripsi, 100) }}</p>
                    
                    <div class="pt-4 border-t border-slate-50 mt-auto">
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Oleh: {{ $post->author_name }}</p>
                        <p class="text-[10px] font-bold text-slate-500 truncate">{{ $post->fakultas }} | {{ $post->angkatan }}</p>
                        <div class="text-[10px] font-bold text-[#4A90D9] mt-2 mb-4">{{ $post->skill_tags }}</div>
                        
                        @if(!empty($post->link))
                            <a href="{{ $post->link }}" target="_blank" class="block w-full py-2 bg-green-500 text-white text-center rounded-xl font-bold text-xs hover:bg-green-600 transition-all">
                                JOIN SEKARANG
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center text-slate-400 font-bold">Tidak ada postingan.</div>
            @endforelse
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('searchInput');
        const clearSearch = document.getElementById('clearSearch');
        searchInput.addEventListener('input', () => clearSearch.classList.toggle('hidden', searchInput.value.length === 0));
        clearSearch.addEventListener('click', () => { window.location.href = "{{ url('/') }}"; });

        function konfirmasiHapus(id) {
            Swal.fire({ title: 'Hapus Postingan?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444', confirmButtonText: 'Ya, Hapus!' })
            .then((result) => { if (result.isConfirmed) document.getElementById('form-hapus-' + id).submit(); });
        }
    </script>
</body>
</html>