<?php
session_start();

require_once 'config/db.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?");
    if ($stmt->execute([$id, $user_id])) {
        $_SESSION['flash_msg'] = "Postingan berhasil dihapus!";
        $_SESSION['flash_type'] = "success";
    } else {
        $_SESSION['flash_msg'] = "Gagal menghapus postingan.";
        $_SESSION['flash_type'] = "error";
    }
}

header("Location: index.php");
exit();