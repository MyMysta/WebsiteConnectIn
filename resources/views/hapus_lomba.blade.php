<?php
session_start();

require_once 'config/db.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM competitions WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['flash_msg'] = "Info lomba berhasil dihapus!";
            $_SESSION['flash_type'] = "success";
        } else {
            $_SESSION['flash_msg'] = "Gagal menghapus: Data tidak ditemukan atau Anda tidak memiliki akses.";
            $_SESSION['flash_type'] = "error";
        }
    } catch (PDOException $e) {
        $_SESSION['flash_msg'] = "Terjadi kesalahan database.";
        $_SESSION['flash_type'] = "error";
    }
}

header("Location: competitions.php");
exit();