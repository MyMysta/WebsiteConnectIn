<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Post | CONNECT.IN</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F0F7FF] min-h-screen">
    
    <nav class="bg-white px-6 py-4 shadow-sm border-b border-slate-100 mb-10">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h2 class="font-black text-2xl tracking-tighter text-[#4A90D9]">CONNECT.IN</h2>
            {{-- Mengarahkan kembali ke route beranda --}}
            <a href="{{ url('/') }}" class="text-sm font-bold text-slate-400 hover:text-red-500 transition-colors">Batal & Kembali</a>
        </div>
    </nav>

    <div class="max-w-2xl mx-auto px-6 pb-20">
        <div class="bg-white p-10 rounded-[40px] shadow-xl shadow-blue-100/50 border border-white">
            <h2 class="text-3xl font-black text-slate-900 mb-2 text-center">Cari Partner Baru</h2>
            <p class="text-slate-400 text-center mb-10 font-medium text-sm">Bagikan ide project atau lomba Anda</p>
            
            {{-- Menampilkan Pesan Error Validasi Laravel --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 text-red-600 rounded-2xl text-xs font-bold border border-red-100">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"></path></svg>
                        <span>Tolong perbaiki kesalahan berikut:</span>
                    </div>
                    <ul class="list-disc list-inside ml-6 font-medium">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Action mengarah ke route POST /tambah sesuai web.php --}}
            <form action="{{ url('/tambah') }}" method="POST" class="space-y-6">
                @csrf {{-- Proteksi Token CSRF Wajib Laravel --}}
                
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Judul Project / Lomba</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Cari Frontend untuk Lomba Gemastik"
                           class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50/50 focus:bg-white focus:border-[#4A90D9] outline-none transition-all text-sm font-medium">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Deskripsi Lengkap</label>
                    <textarea name="deskripsi" rows="5" required placeholder="Jelaskan detail project dan peran yang dibutuhkan..."
                              class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50/50 focus:bg-white focus:border-[#4A90D9] outline-none transition-all text-sm font-medium">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Kategori</label>
                        <select name="kategori" class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50/50 focus:bg-white focus:border-[#4A90D9] outline-none transition-all text-sm font-bold text-slate-700">
                            <option value="Proyek" {{ old('kategori') == 'Proyek' ? 'selected' : '' }}>Proyek</option>
                            <option value="Lomba" {{ old('kategori') == 'Lomba' ? 'selected' : '' }}>Lomba</option>
                            <option value="Penelitian" {{ old('kategori') == 'Penelitian' ? 'selected' : '' }}>Penelitian</option>
                            <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Skill Tags</label>
                        <input type="text" name="skill_tags" value="{{ old('skill_tags') }}" required placeholder="PHP, UI/UX, React"
                               class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50/50 focus:bg-white focus:border-[#4A90D9] outline-none transition-all text-sm font-medium">
                    </div>
                </div>

                <button type="submit" class="w-full py-5 bg-[#4A90D9] text-white rounded-2xl font-bold shadow-lg shadow-blue-100 hover:bg-[#357ABD] transition-all transform active:scale-[0.98] mt-4 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    Posting Sekarang
                </button>
            </form>
        </div>
    </div>

    <footer class="text-center py-10 text-slate-400 text-sm font-bold uppercase tracking-widest">
        &copy; 2026 CONNECT.IN — SDG 4 & 17 Collaborative Effort
    </footer>
</body>
</html>