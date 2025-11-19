<?php
// auth/logout.php
session_start();

session_destroy();

// Redirect ke halaman login dengan pesan
session_start();
$_SESSION['message'] = "Anda telah berhasil logout.";
header("Location: login.php");
exit();
