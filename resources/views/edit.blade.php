<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Postingan | CONNECT.IN</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F0F7FF] min-h-screen py-10">

    <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
        <h1 class="text-2xl font-black text-slate-900 mb-6">Edit Postingan</h1>

        <form action="{{ url('update?id='.$post->id) }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-2">Judul Project / Lomba</label>
                <input type="text" name="judul" value="{{ $post->judul }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-400 outline-none" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Lengkap</label>
                <textarea name="deskripsi" rows="5" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-400 outline-none" required>{{ $post->deskripsi }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kategori</label>
                    <select name="kategori" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none">
                        <option value="Proyek" {{ $post->kategori == 'Proyek' ? 'selected' : '' }}>Proyek</option>
                        <option value="Lomba" {{ $post->kategori == 'Lomba' ? 'selected' : '' }}>Lomba</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Skill Tags</label>
                    <input type="text" name="skill_tags" value="{{ $post->skill_tags }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none" required>
                </div>
            </div>

            <div class="flex gap-4">
                <a href="{{ url('/') }}" class="flex-1 text-center py-3 bg-slate-100 text-slate-600 rounded-xl font-bold hover:bg-slate-200 transition-all">Batal</a>
                <button type="submit" class="flex-1 py-3 bg-[#4A90D9] text-white rounded-xl font-bold shadow-lg hover:bg-[#357ABD] transition-all">Update Postingan</button>
            </div>
        </form>
    </div>

</body>
</html>