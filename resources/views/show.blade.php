<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | CONNECT.IN</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F0F7FF] py-10">

<div class="max-w-4xl mx-auto bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
    <div class="flex items-center gap-8">
        <div class="w-32 h-32 rounded-full bg-slate-200 overflow-hidden border-4 border-blue-50">
            @if($user->foto_profil)
                <img src="{{ asset('storage/' . $user->foto_profil) }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-slate-400 text-4xl font-black">
                    {{ substr($user->name, 0, 1) }}
                </div>
            @endif
        </div>

        <div>
            <h1 class="text-3xl font-black text-slate-900">{{ $user->name }}</h1>
            <p class="text-slate-500 font-medium mt-1">Angkatan {{ $user->angkatan ?? '-' }}</p>
            <div class="mt-4 flex gap-2">
                <span class="px-3 py-1 bg-blue-50 text-[#4A90D9] text-xs font-bold rounded-full">{{ $user->fakultas ?? 'Fakultas Belum Diatur' }}</span>
                <span class="px-3 py-1 bg-slate-100 text-slate-600 text-xs font-bold rounded-full">{{ $user->prodi ?? 'Prodi Belum Diatur' }}</span>
            </div>
        </div>
    </div>

    <div class="mt-8 border-t pt-8">
        <h3 class="font-bold text-slate-900 mb-3">Skill & Keahlian</h3>
        <div class="flex flex-wrap gap-2">
            @foreach(explode(',', $user->skill ?? '') as $skill)
                @if(!empty(trim($skill)))
                    <span class="px-4 py-2 border border-slate-200 rounded-xl text-sm font-medium text-slate-700">
                        {{ trim($skill) }}
                    </span>
                @endif
            @endforeach
        </div>
    </div>

    <div class="mt-10 flex gap-4">
        <a href="{{ route('profile.edit') }}" class="px-6 py-3 bg-[#4A90D9] text-white rounded-xl font-bold hover:bg-[#357ABD]">Edit Profil</a>
        <a href="{{ url('/') }}" class="px-6 py-3 bg-slate-100 text-slate-600 rounded-xl font-bold hover:bg-slate-200">Kembali ke Beranda</a>
    </div>
</div>

</body>
</html>