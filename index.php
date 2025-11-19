<?php
// index.php
$page_title = "Selamat Datang di Moneta";

include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="w-full">
    <div class="relative w-full bg-gradient-to-br from-indigo-600 to-blue-500 -mt-10 py-20 sm:py-24 md:py-32">
        <div class="absolute inset-0 opacity-20 pointer-events-none"></div>

        <div class="max-w-screen-xl mx-auto px-0 text-center">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-white tracking-tight">
                Kelola Keuangan Kelas dengan <span class="block">Mudah dan Modern</span>
            </h1>

            <p class="mt-6 max-w-3xl mx-auto text-lg text-indigo-100">
                Moneta adalah solusi digital untuk bendahara kelas. Ucapkan selamat tinggal pada buku kas manual dan sambut era pencatatan keuangan yang transparan, cepat, dan bebas repot.
            </p>

            <div class="mt-10">
                <a href="<?php echo isset($_SESSION['user_id']) ? base_url('dashboard.php') : base_url('auth/register.php'); ?>"
                    class="bg-white text-indigo-600 font-bold py-3 px-8 rounded-full shadow-lg transform hover:scale-105 hover:bg-gray-100 hover:text-indigo-700 transition-all duration-300">
                    <?php echo isset($_SESSION['user_id']) ? 'Lihat Dashboard' : 'Mulai Sekarang - Gratis'; ?>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="py-16 sm:py-24 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900">Fitur Unggulan Moneta</h2>
            <p class="mt-4 max-w-2xl mx-auto text-lg text-gray-500">
                Semua yang Anda butuhkan untuk administrasi keuangan kelas yang efisien.
            </p>
        </div>

        <div class="mt-16 grid gap-10 md:grid-cols-2 lg:grid-cols-3">

            <!-- Card 1 -->
            <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-xl transform hover:-translate-y-1 transition">
                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <h3 class="mt-6 text-lg font-bold text-gray-900">Pencatatan Cepat</h3>
                <p class="mt-2 text-base text-gray-600">
                    Catat setiap pemasukan dan pengeluaran dengan form simpel dan cepat.
                </p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-xl transform hover:-translate-y-1 transition">
                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <h3 class="mt-6 text-lg font-bold text-gray-900">Dashboard Ringkas</h3>
                <p class="mt-2 text-base text-gray-600">
                    Lihat total pemasukan, pengeluaran, dan saldo akhir secara real-time.
                </p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-xl transform hover:-translate-y-1 transition">
                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="mt-6 text-lg font-bold text-gray-900">Riwayat Lengkap</h3>
                <p class="mt-2 text-base text-gray-600">
                    Akses dan kelola seluruh riwayat transaksi dengan mudah.
                </p>
            </div>

        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>
