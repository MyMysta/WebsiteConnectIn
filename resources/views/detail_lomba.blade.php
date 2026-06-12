<?php
session_start();
require_once 'config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: competitions.php"); exit(); }

$stmt = $pdo->prepare("SELECT competitions.*, users.nama as pembuat FROM competitions JOIN users ON competitions.user_id = users.id WHERE competitions.id = ?");
$stmt->execute([$id]);
$lomba = $stmt->fetch();

if (!$lomba) { die("Data lomba tidak ditemukan."); }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $lomba['judul'] ?> | CONNECT.IN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .swal2-popup {
            border-radius: 30px !important;
            padding: 2rem !important;
        }
        .swal2-confirm {
            border-radius: 15px !important;
            font-weight: bold !important;
            padding: 12px 30px !important;
        }
    </style>
</head>
<body class="bg-[#F0F7FF] min-h-screen">
    <div class="max-w-4xl mx-auto px-6 py-12">
        <a href="competitions.php" class="inline-flex items-center gap-2 text-[#4A90D9] font-bold mb-8 hover:gap-3 transition-all">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>

        <div class="bg-white rounded-[40px] overflow-hidden shadow-2xl shadow-blue-100/50 border border-white">
            <div class="h-80 bg-slate-200 relative">
                <?php if ($lomba['gambar']): ?>
                    <img src="uploads/<?= $lomba['gambar'] ?>" class="w-full h-full object-cover">
                <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                        <i class="fa-solid fa-image text-8xl"></i>
                    </div>
                <?php endif; ?>
                <div class="absolute top-6 left-6">
                    <span class="px-6 py-2 bg-white/90 backdrop-blur shadow-sm rounded-full text-[#4A90D9] text-xs font-black uppercase tracking-widest">
                        <?= $lomba['kategori'] ?>
                    </span>
                </div>
            </div>

            <div class="p-12">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <h1 class="text-4xl font-black text-slate-900 mb-4"><?= $lomba['judul'] ?></h1>
                        <div class="flex items-center gap-4 text-slate-500 font-medium">
                            <span class="flex items-center gap-2"><i class="fa-solid fa-building"></i> <?= $lomba['penyelenggara'] ?></span>
                            <span class="text-slate-200">|</span>
                            <span class="flex items-center gap-2"><i class="fa-solid fa-user-edit"></i> Posted by <?= $lomba['pembuat'] ?></span>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Deadline</p>
                        <p class="text-2xl font-black text-red-500"><?= date('d M Y', strtotime($lomba['deadline'])) ?></p>
                    </div>
                </div>

                <div class="prose prose-slate max-w-none mb-12">
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Deskripsi Lomba</h3>
                    <p class="text-slate-600 leading-relaxed text-lg">
                        <?= nl2br(htmlspecialchars($lomba['deskripsi'])) ?>
                    </p>
                </div>

                <div class="pt-8 border-t border-slate-100 flex justify-between items-center">
                    <div class="text-slate-500 text-sm italic">
                        *Pastikan anda sudah memiliki tim sebelum mendaftar.
                    </div>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <button onclick="konfirmasiIkuti()" class="px-12 py-4 bg-[#4A90D9] text-white rounded-2xl font-bold shadow-xl shadow-blue-200 hover:bg-[#2C6FAC] hover:-translate-y-1 transition-all">
                            Ikuti Lomba Sekarang
                        </button>
                    <?php else: ?>
                        <a href="login.php" class="px-12 py-4 bg-slate-100 text-slate-400 rounded-2xl font-bold">
                            Login untuk Mengikuti
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
    function konfirmasiIkuti() {
        Swal.fire({
            title: 'Konfirmasi Pendaftaran',
            text: "Apakah Anda yakin ingin mendaftar ke lomba '<?= htmlspecialchars($lomba['judul']) ?>'?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4A90D9',
            cancelButtonColor: '#cbd5e1',
            confirmButtonText: 'Ya, Daftar!',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Berhasil terdaftar! Anda akan segera dihubungi penyelenggara.',
                    icon: 'success',
                    confirmButtonColor: '#4A90D9',
                    allowOutsideClick: false 
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'competitions.php';
                    }
                });
            }
        })
    }
    </script>
</body>
</html>