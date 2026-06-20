<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil | CONNECT.IN</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F0F7FF] min-h-screen py-10">

    <div class="max-w-xl mx-auto px-6">
        <div class="mb-8">
            <h1 class="text-3xl font-black text-slate-900">Edit Profil</h1>
            <p class="text-slate-500 font-medium">Lengkapi data diri Anda agar partner lebih mudah mengenal Anda.</p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-100 text-green-700 font-bold border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
            @csrf
            @method('PUT') 
            
            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4A90D9] outline-none" 
                       placeholder="Masukkan nama lengkap Anda" required>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-2">Foto Profil</label>
                <input type="file" name="foto_profil" class="w-full px-4 py-2 rounded-xl border border-slate-200 outline-none">
                @if($user->foto_profil)
                    <p class="text-xs text-slate-400 mt-1">Foto saat ini: {{ basename($user->foto_profil) }}</p>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="mb-6">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Fakultas</label>
                    <input type="text" name="fakultas" value="{{ old('fakultas', $user->fakultas) }}" 
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4A90D9] outline-none" 
                           placeholder="Contoh: Fakultas Teknik" required>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Program Studi</label>
                    <input type="text" name="prodi" value="{{ old('prodi', $user->prodi) }}" 
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4A90D9] outline-none" 
                           placeholder="Contoh: Teknik Informatika" required>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-2">Angkatan</label>
                <input type="text" name="angkatan" value="{{ old('angkatan', $user->angkatan) }}" 
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4A90D9] outline-none" 
                       placeholder="Contoh: 2023" required>
            </div>

            <div class="mb-8">
                <label class="block text-sm font-bold text-slate-700 mb-2">Skill (Pisahkan dengan koma)</label>
                <input type="text" name="skill" value="{{ old('skill', $user->skill) }}" 
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4A90D9] outline-none" 
                       placeholder="Contoh: Laravel, UI/UX, Python" required>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="flex-1 px-6 py-3 bg-[#4A90D9] text-white rounded-xl font-bold hover:bg-[#357ABD] transition-all">
                    Simpan Perubahan
                </button>
                
                <button type="button" onclick="history.back()" class="px-6 py-3 bg-slate-100 text-slate-600 rounded-xl font-bold hover:bg-slate-200 transition-all">
                    Kembali
                </button>
            </div>
        </form>

        <div class="mt-8 p-6 bg-white border border-slate-100 rounded-2xl shadow-sm">
            @if(auth()->user()->is_pro)
                <div class="flex items-center gap-3 p-4 bg-green-50 rounded-xl border border-green-200">
                    <span class="text-xl">⭐</span>
                    <p class="font-bold text-green-700">Status Anda: Akun Pro Member</p>
                </div>
            @else
                <h3 class="font-bold text-slate-800 text-lg mb-2">Upgrade ke Akun Pro ⭐</h3>
                <p class="text-sm text-slate-500 mb-4">Dapatkan akses ke fitur eksklusif dan prioritaskan postingan Anda!</p>
                <form action="{{ route('upgrade.pro') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full px-6 py-3 bg-yellow-400 text-white rounded-xl font-bold hover:bg-yellow-500 transition-all">
                        Aktifkan Sekarang
                    </button>
                </form>
            @endif
        </div>
    </div>

</body>
</html>