<?php
// auth/verify.php
require_once '../config/database.php';

$page_title = "Verifikasi Akun";
$message = '';
$error = '';

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    $stmt = $pdo->prepare("SELECT id, is_verified FROM users WHERE token = ?");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if ($user) {
        if ($user['is_verified'] == 1) {
            $message = "Akun Anda sudah pernah diverifikasi sebelumnya. Silakan login.";
        } else {
            $update_stmt = $pdo->prepare("UPDATE users SET is_verified = 1, token = NULL WHERE id = ?");
            if ($update_stmt->execute([$user['id']])) {
                $message = "Verifikasi berhasil! Anda sekarang dapat login ke akun Anda.";
            } else {
                $error = "Terjadi kesalahan saat memverifikasi akun Anda. Silakan coba lagi.";
            }
        }
    } else {
        $error = "Token verifikasi tidak valid atau sudah kedaluwarsa.";
    }
} else {
    $error = "Tidak ada token verifikasi yang diberikan.";
}

include '../includes/header.php';
?>

<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="bg-white shadow-lg rounded-lg p-8 text-center">
            <h1 class="text-2xl font-bold text-gray-900 mb-4"><?php echo $page_title; ?></h1>
            
            <?php if ($message): ?>
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                    <p><?php echo $message; ?></p>
                </div>
                <a href="login.php" class="w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Lanjut ke Login
                </a>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                    <p><?php echo $error; ?></p>
                </div>
                <a href="register.php" class="w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Kembali ke Registrasi
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>