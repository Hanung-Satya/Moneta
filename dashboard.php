<?php
// dashboard.php
session_start();
require_once 'auth/auth.php';
require_once 'config/database.php';

$page_title = "Dashboard";
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Hitung total pemasukan
$stmt_pemasukan = $pdo->prepare("SELECT SUM(jumlah) as total FROM transaksi WHERE user_id = ? AND jenis = 'pemasukan'");
$stmt_pemasukan->execute([$user_id]);
$total_pemasukan = $stmt_pemasukan->fetchColumn() ?: 0;

// Hitung total pengeluaran
$stmt_pengeluaran = $pdo->prepare("SELECT SUM(jumlah) as total FROM transaksi WHERE user_id = ? AND jenis = 'pengeluaran'");
$stmt_pengeluaran->execute([$user_id]);
$total_pengeluaran = $stmt_pengeluaran->fetchColumn() ?: 0;

// Hitung saldo akhir
$saldo_akhir = $total_pemasukan - $total_pengeluaran;

// Ambil beberapa transaksi terakhir
$stmt_recent = $pdo->prepare("SELECT * FROM transaksi WHERE user_id = ? ORDER BY tanggal DESC, created_at DESC LIMIT 5");
$stmt_recent->execute([$user_id]);
$recent_transaksi = $stmt_recent->fetchAll();

// Tentukan path include berdasarkan lokasi file
$path_prefix = '';
if (strpos(getcwd(), 'auth') !== false || strpos(getcwd(), 'transaksi') !== false) {
    $path_prefix = '../';
}
include $path_prefix . 'includes/header.php';
?>

<div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">
        Selamat Datang, <?php echo htmlspecialchars($user_name); ?>!
    </h1>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Pemasukan Card -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500 flex items-center">
            <div class="bg-green-100 rounded-full p-3 mr-4">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01"></path></svg>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500 uppercase">Total Pemasukan</h3>
                <p class="text-2xl font-bold text-gray-800">Rp <?php echo number_format($total_pemasukan, 0, ',', '.'); ?></p>
            </div>
        </div>

        <!-- Pengeluaran Card -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500 flex items-center">
            <div class="bg-red-100 rounded-full p-3 mr-4">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01"></path></svg>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500 uppercase">Total Pengeluaran</h3>
                <p class="text-2xl font-bold text-gray-800">Rp <?php echo number_format($total_pengeluaran, 0, ',', '.'); ?></p>
            </div>
        </div>

        <!-- Saldo Akhir Card -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500 flex items-center">
            <div class="bg-blue-100 rounded-full p-3 mr-4">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500 uppercase">Saldo Akhir</h3>
                <p class="text-2xl font-bold text-gray-800">Rp <?php echo number_format($saldo_akhir, 0, ',', '.'); ?></p>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">Transaksi Terakhir</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($recent_transaksi)): ?>
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada transaksi.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recent_transaksi as $transaksi): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo htmlspecialchars(date('d M Y', strtotime($transaksi['tanggal']))); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 font-medium"><?php echo htmlspecialchars($transaksi['deskripsi']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $transaksi['jenis'] == 'pemasukan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                        <?php echo ucfirst($transaksi['jenis']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Rp <?php echo number_format($transaksi['jumlah'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="p-6 bg-gray-50 text-center">
            <a href="<?php echo base_url('transaksi/index.php'); ?>" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                Lihat Semua Transaksi &rarr;
            </a>
        </div>
    </div>
</div>

<?php include $path_prefix . 'includes/footer.php'; ?>