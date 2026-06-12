<?php
session_start();
require_once 'config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT posts.*, users.nama, users.email 
                      FROM posts 
                      JOIN users ON posts.user_id = users.id 
                      WHERE posts.id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    $_SESSION['flash_msg'] = "Data tidak ditemukan.";
    $_SESSION['flash_type'] = "error";
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($post['judul']) ?> | Detail | CONNECT.IN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .swal2-popup { border-radius: 30px !important; padding: 2rem !important; }
        .swal2-confirm { border-radius: 15px !important; font-weight: bold !important; padding: 12px 30px !important; }
    </style>
</head>
<body class="bg-[#F0F7FF] min-h-screen">

    <nav class="bg-white px-6 py-4 shadow-sm border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h2 class="font-black text-2xl tracking-tighter text-[#4A90D9]">CONNECT.IN</h2>
            <a href="index.php" class="text-sm font-bold text-slate-600 hover:text-[#4A90D9] transition-all">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto px-6 py-12">
        <a href="index.php" class="inline-flex items-center gap-2 text-[#4A90D9] font-bold mb-8 hover:gap-3 transition-all">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Partner
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white p-10 rounded-[40px] shadow-2xl shadow-blue-100/50 border border-white">
                    <span class="px-6 py-2 bg-blue-50 text-[#4A90D9] text-xs font-black uppercase tracking-widest rounded-full mb-6 inline-block">
                        <?= htmlspecialchars($post['kategori'] ?? 'Kategori') ?>
                    </span>
                    
                    <h1 class="text-4xl font-black text-slate-900 mb-4 leading-tight">
                        <?= htmlspecialchars($post['judul']) ?>
                    </h1>
                    
                    <div class="flex items-center gap-4 text-slate-400 font-medium mb-10 pb-8 border-b border-slate-50 text-sm">
                        <span class="flex items-center gap-2"><i class="fa-regular fa-calendar"></i> <?= (new DateTime($post['created_at']))->format('d F Y') ?></span>
                        <span>•</span>
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check <?= ($post['status'] ?? '') == 'Aktif' ? 'text-green-500' : 'text-slate-300' ?>"></i> 
                            Status: <?= htmlspecialchars($post['status'] ?? 'Open') ?>
                        </span>
                    </div>

                    <div class="prose prose-slate max-w-none">
                        <h3 class="text-xl font-bold text-slate-900 mb-4">Deskripsi Project</h3>
                        <p class="text-slate-600 leading-relaxed mb-10 text-lg">
                            <?= nl2br(htmlspecialchars($post['deskripsi'])) ?>
                        </p>

                        <h3 class="text-xl font-bold text-slate-900 mb-4">Skill yang Dibutuhkan</h3>
                        <div class="flex flex-wrap gap-2 mb-8">
                            <?php 
                            $tags = explode(',', $post['skill_tags'] ?? '');
                            foreach($tags as $tag): 
                                if (trim($tag)):
                            ?>
                                <span class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-sm font-bold border border-slate-200">
                                    #<?= htmlspecialchars(trim($tag)) ?>
                                </span>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white p-8 rounded-[40px] shadow-2xl shadow-blue-100/50 border border-white sticky top-28">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-6">Informasi Pemilik</h3>
                    
                    <div class="space-y-4 mb-8">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase">Nama Lengkap</p>
                            <p class="font-bold text-slate-900"><?= htmlspecialchars($post['nama']) ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase">Fakultas / Prodi</p>
                            <p class="font-bold text-slate-900"><?= htmlspecialchars($post['fakultas'] ?? '-') ?></p>
                            <p class="text-sm text-slate-500">
                                <?= htmlspecialchars($post['prodi'] ?? '-') ?> 
                                (<?= htmlspecialchars($post['angkatan'] ?? '-') ?>)
                            </p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <?php if ($_SESSION['user_id'] == $post['user_id']): ?>
                                <a href="edit.php?id=<?= $post['id'] ?>" class="w-full flex items-center justify-center gap-2 py-4 bg-yellow-50 text-yellow-600 rounded-2xl font-bold hover:bg-yellow-500 hover:text-white transition-all">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit Postingan
                                </a>
                                <button onclick="konfirmasiHapus('hapus.php?id=<?= $post['id'] ?>')" class="w-full flex items-center justify-center gap-2 py-4 bg-red-50 text-red-500 rounded-2xl font-bold hover:bg-red-500 hover:text-white transition-all">
                                    <i class="fa-solid fa-trash"></i> Hapus Post
                                </button>
                            <?php else: ?>
                                <button onclick="gabungPartner()" class="w-full py-4 bg-[#4A90D9] text-white rounded-2xl font-bold shadow-xl shadow-blue-200 hover:bg-[#2C6FAC] hover:-translate-y-1 transition-all">
                                    Gabung Sekarang
                                </button>
                                <a href="mailto:<?= $post['email'] ?>" class="w-full flex items-center justify-center gap-2 py-4 border-2 border-slate-100 text-slate-600 rounded-2xl font-bold hover:bg-slate-50 transition-all">
                                    <i class="fa-solid fa-envelope"></i> Kontak via Email
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="login.php" class="w-full block text-center py-4 bg-slate-100 text-slate-400 rounded-2xl font-bold">
                                Login untuk Bergabung
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function gabungPartner() {
        Swal.fire({
            title: 'Kirim Permintaan?',
            text: "Penyelenggara akan menerima notifikasi ketertarikan Anda.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4A90D9',
            cancelButtonColor: '#cbd5e1',
            confirmButtonText: 'Ya, Kirim!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Permintaan bergabung telah dikirim ke <?= htmlspecialchars($post['nama']) ?>.',
                    icon: 'success',
                    confirmButtonColor: '#4A90D9'
                }).then(() => {
                    window.location.href = 'index.php';
                });
            }
        })
    }

    function konfirmasiHapus(url) {
        Swal.fire({
            title: 'Hapus Postingan?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#cbd5e1',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        })
    }
    </script>
</body>
</html>