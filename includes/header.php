<?php
// includes/header.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

define('BASE_URL', 'http://localhost/Moneta/');


// Fungsi base_url sekarang akan menggunakan konstanta di atas
function base_url($path = '') {
    return BASE_URL . ltrim($path, '/');
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Moneta' : 'Moneta - Pencatat Kas Kelas'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        input, select, textarea, button { font-family: inherit; }
    </style>
</head>
<body class="h-full">
    <div class="min-h-full">
        <?php include_once __DIR__ . '/navbar.php'; ?>

        <main class="min-h-screen py-10">
            <div class="max-w-7xl mx-auto px-2 sm:px-4 lg:px-4">
