<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik Pengguna | CONNECT.IN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-[#F0F7FF]">

    <nav class="bg-white px-4 md:px-6 py-4 shadow-sm border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-4">
            <h2 class="font-black text-xl md:text-2xl tracking-tighter text-[#4A90D9]">CONNECT.IN</h2>
            
            <div class="flex items-center gap-4 md:gap-8">
                <a href="{{ url('/') }}" class="text-xs md:text-sm font-bold text-[#1A2E42] hover:text-[#4A90D9]">Cari Partner</a>
                <a href="{{ url('competitions') }}" class="text-xs md:text-sm font-bold text-[#1A2E42] hover:text-[#4A90D9]">Lomba</a>
                <a href="{{ route('stats.index') }}" class="text-xs md:text-sm font-bold text-[#4A90D9]">Stats</a>
                
                <div class="flex items-center gap-3 md:gap-4 border-l pl-4 md:pl-8 border-slate-100">
                    @auth
                        <img src="{{ auth()->user()->foto_profil ? asset('storage/' . auth()->user()->foto_profil) : 'https://ui-avatars.com/api/?name='.auth()->user()->name }}" class="w-10 h-10 rounded-full object-cover border border-slate-200">
                        <div class="hidden md:flex flex-col">
                            <span class="text-xs font-bold text-slate-800 uppercase">{{ auth()->user()->name }}</span>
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

    <div class="max-w-6xl mx-auto px-6 py-10">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-black text-slate-900">Statistik Pengguna</h1>
            <a href="{{ url()->previous() }}" class="text-[#4A90D9] font-bold hover:underline">&larr; Kembali</a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border">
                <h3 class="font-bold mb-4 text-slate-700">Distribusi Fakultas</h3>
                <div id="fakultasLegend" class="flex flex-wrap gap-2 mb-4"></div>
                <canvas id="fakultasChart" height="250"></canvas>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border">
                <h3 class="font-bold mb-4 text-slate-700">Distribusi Prodi</h3>
                <div id="prodiLegend" class="flex flex-wrap gap-2 mb-4"></div>
                <canvas id="prodiChart" height="250"></canvas>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border">
                <h3 class="font-bold mb-4 text-slate-700">Distribusi Angkatan</h3>
                <canvas id="angkatanChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <script>
        const fData = {!! json_encode($fakultasData->values()) !!};
        const fLabel = {!! json_encode($fakultasData->keys()) !!};
        const pData = {!! json_encode($prodiData->values()) !!};
        const pLabel = {!! json_encode($prodiData->keys()) !!};
        const aData = {!! json_encode($angkatanData->values()) !!};
        const aLabel = {!! json_encode($angkatanData->keys()) !!};

        const colors = ['#4A90D9', '#357ABD', '#82B1FF', '#64B5F6', '#1E88E5', '#1565C0'];

        // Helper untuk membuat legend manual
        function createLegend(containerId, labels, colors) {
            const container = document.getElementById(containerId);
            labels.forEach((label, i) => {
                container.innerHTML += `
                    <div class="flex items-center gap-1">
                        <div class="w-3 h-3 rounded-sm" style="background:${colors[i % colors.length]}"></div>
                        <span class="text-[9px] text-slate-600 font-bold">${label}</span>
                    </div>`;
            });
        }

        createLegend('fakultasLegend', fLabel, colors);
        createLegend('prodiLegend', pLabel, colors);

        // 1. Grafik Fakultas (Pie)
        new Chart(document.getElementById('fakultasChart'), {
            type: 'pie',
            data: { labels: fLabel, datasets: [{ data: fData, backgroundColor: colors }] },
            options: { plugins: { legend: { display: false } } }
        });

        // 2. Grafik Prodi (Doughnut)
        new Chart(document.getElementById('prodiChart'), {
            type: 'doughnut',
            data: { labels: pLabel, datasets: [{ data: pData, backgroundColor: colors }] },
            options: { plugins: { legend: { display: false } } }
        });

        // 3. Grafik Angkatan (Bar)
        new Chart(document.getElementById('angkatanChart'), {
            type: 'bar',
            data: { 
                labels: aLabel, 
                datasets: [{ label: 'Jumlah User', data: aData, backgroundColor: '#4A90D9' }] 
            },
            options: { 
                plugins: { legend: { labels: { font: { size: 10, weight: 'bold' } } } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } 
            }
        });
    </script>
</body>
</html>