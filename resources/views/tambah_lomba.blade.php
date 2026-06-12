<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Lomba | CONNECT.IN</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F0F7FF] min-h-screen py-10">

    <div class="max-w-2xl mx-auto px-6">
        <div class="mb-8">
            <h1 class="text-3xl font-black text-slate-900">Posting Lomba Baru</h1>
            <p class="text-slate-500 font-medium">Bagikan informasi lomba agar dapat dilihat pengguna lain.</p>
        </div>

        <form action="{{ url('tambah-lomba') }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
            @csrf
            
            <div class="mb-5">
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lomba</label>
                <input type="text" name="nama_lomba" required 
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4A90D9] outline-none">
            </div>

            <div class="mb-5">
                <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Lengkap</label>
                <textarea name="deskripsi" required rows="4" 
                          class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4A90D9] outline-none"></textarea>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-bold text-slate-700 mb-2">Upload Poster Lomba</label>
                <input type="file" name="poster" accept="image/*" required 
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4A90D9] outline-none">
                <p class="text-[10px] text-slate-400 mt-1">Format: JPG, PNG, WEBP (Maks. 5MB)</p>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-bold text-slate-700 mb-2">Link Pendaftaran (URL)</label>
                <input type="url" name="link" required placeholder="https://" 
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4A90D9] outline-none">
            </div>

            {{-- FITUR PRO: Opsi Jadikan Lomba Utama --}}
            @if(auth()->user()->is_pro)
                <div class="mb-8 p-4 bg-yellow-50 border border-yellow-200 rounded-xl">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" class="w-5 h-5 accent-yellow-500">
                        <span class="text-sm font-bold text-yellow-800">Jadikan ini Lomba Utama (Featured)</span>
                    </label>
                    <p class="text-[10px] text-yellow-600 mt-1 ml-8">Lomba Anda akan muncul di urutan teratas.</p>
                </div>
            @endif

            <div class="flex gap-3">
                <button type="submit" class="flex-1 px-6 py-3 bg-[#4A90D9] text-white rounded-xl font-bold hover:bg-[#357ABD] transition-all">
                    Simpan Lomba
                </button>
                <a href="{{ url('competitions') }}" class="px-6 py-3 bg-slate-100 text-slate-600 rounded-xl font-bold hover:bg-slate-200 transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>

</body>
</html>