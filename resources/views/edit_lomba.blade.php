<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lomba | CONNECT.IN</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F0F7FF] min-h-screen py-10">

    <div class="max-w-2xl mx-auto px-6">
        <div class="mb-8">
            <h1 class="text-3xl font-black text-slate-900">Edit Informasi Lomba</h1>
            <p class="text-slate-500 font-medium">Perbarui detail lomba Anda di bawah ini.</p>
        </div>

        <form action="{{ url('update-lomba/'.$lomba->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
            @csrf
            
            <div class="mb-5">
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lomba</label>
                <input type="text" name="nama_lomba" value="{{ $lomba->nama_lomba }}" required 
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4A90D9] outline-none">
            </div>

            <div class="mb-5">
                <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Lengkap</label>
                <textarea name="deskripsi" required rows="4" 
                          class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4A90D9] outline-none">{{ $lomba->deskripsi }}</textarea>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-bold text-slate-700 mb-2">Ganti Poster (Opsional)</label>
                @if($lomba->poster)
                    <div class="mb-2">
                        <p class="text-xs text-slate-500 mb-1">Poster saat ini:</p>
                        <img src="{{ asset('storage/' . $lomba->poster) }}" class="w-20 h-20 object-cover rounded-lg">
                    </div>
                @endif
                <input type="file" name="poster" accept="image/*" 
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4A90D9] outline-none">
            </div>

            <div class="mb-8">
                <label class="block text-sm font-bold text-slate-700 mb-2">Link Pendaftaran (URL)</label>
                <input type="url" name="link" value="{{ $lomba->link }}" required 
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4A90D9] outline-none">
            </div>

            <div class="flex gap-3">
                <button type="submit" class="flex-1 px-6 py-3 bg-[#4A90D9] text-white rounded-xl font-bold hover:bg-[#357ABD] transition-all">
                    Simpan Perubahan
                </button>
                <a href="{{ url('competitions') }}" class="px-6 py-3 bg-slate-100 text-slate-600 rounded-xl font-bold hover:bg-slate-200 transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>

</body>
</html>