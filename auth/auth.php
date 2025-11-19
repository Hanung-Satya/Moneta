<?php
// auth/auth.php

// Mulai session jika belum ada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login atau belum
if (!isset($_SESSION['user_id'])) {
    // Jika belum, redirect ke halaman login
    $_SESSION['message'] = "Anda harus login untuk mengakses halaman ini.";
    // Perbaiki path redirect agar absolut dari root proyek
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $script_path = str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);
    $base_path = rtrim($script_path, '/');
    $base_path = preg_replace('/\/transaksi$/', '', $base_path); // Hapus /transaksi jika ada
    $login_url = $protocol . '://' . $host . $base_path . '/auth/login.php';
    
    header("Location: " . $login_url);
    exit();
}
