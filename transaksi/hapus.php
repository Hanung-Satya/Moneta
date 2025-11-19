<?php
// transaksi/hapus.php
require_once '../auth/auth.php';
require_once '../config/database.php';

$transaksi_id = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id'];

if (!$transaksi_id) {
    header("Location: index.php");
    exit();
}

try {
    // Memastikan transaksi milik user yang sedang login sebelum menghapus
    $stmt = $pdo->prepare("DELETE FROM transaksi WHERE id = ? AND user_id = ?");
    $stmt->execute([$transaksi_id, $user_id]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['message'] = "Transaksi berhasil dihapus.";
    } else {
        $_SESSION['message'] = "Gagal menghapus transaksi. Data tidak ditemukan atau Anda tidak memiliki akses.";
    }
} catch (PDOException $e) {
    $_SESSION['message'] = "Error: " . $e->getMessage();
}

header("Location: index.php");
exit();
