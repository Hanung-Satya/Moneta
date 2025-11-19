<?php
// transaksi/tambah.php
require_once '../auth/auth.php';
require_once '../config/database.php';

$page_title = "Tambah Transaksi";
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jenis = $_POST['jenis'];
    $deskripsi = trim($_POST['deskripsi']);
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];
    $user_id = $_SESSION['user_id'];

    if (empty($jenis) || empty($deskripsi) || empty($jumlah) || empty($tanggal)) {
        $error = "Semua field wajib diisi.";
    } elseif (!is_numeric($jumlah) || $jumlah <= 0) {
        $error = "Jumlah harus berupa angka positif.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO transaksi (user_id, jenis, deskripsi, jumlah, tanggal) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $jenis, $deskripsi, $jumlah, $tanggal]);

            $_SESSION['message'] = "Transaksi berhasil ditambahkan.";
            header("Location: index.php");
            exit();
        } catch (PDOException $e) {
            $error = "Gagal menambahkan transaksi: " . $e->getMessage();
        }
    }
}

include '../includes/header.php';
?>

<div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h1 class="text-xl font-bold text-gray-800">Tambah Transaksi Baru</h1>
            <p class="mt-1 text-sm text-gray-600">Isi detail transaksi di bawah ini.</p>
        </div>
        <form action="tambah.php" method="POST" class="p-6 space-y-6 bg-gray-50">
            <?php if ($error): ?>
                <div class="rounded-md bg-red-50 p-4">
                    <p class="text-sm font-medium text-red-800"><?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <div>
                <label for="jenis" class="block text-sm font-medium text-gray-700">Jenis Transaksi</label>
                <select id="jenis" name="jenis" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="pemasukan">Pemasukan</option>
                    <option value="pengeluaran">Pengeluaran</option>
                </select>
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <div class="mt-1">
                    <input type="text" id="deskripsi" name="deskripsi" required placeholder="Contoh: Uang kas minggu pertama" class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                </div>
            </div>

            <div>
                <label for="jumlah" class="block text-sm font-medium text-gray-700">Jumlah (Rp)</label>
                <div class="mt-1">
                    <input type="number" id="jumlah" name="jumlah" step="1" required placeholder="50000" class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                </div>
            </div>

            <div>
                <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal</label>
                <div class="mt-1">
                    <input type="date" id="tanggal" name="tanggal" value="<?php echo date('Y-m-d'); ?>" required class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                </div>
            </div>

            <div class="flex justify-end space-x-4 pt-4 border-t border-gray-200">
                <a href="index.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-md inline-flex items-center transition">
                    Kembali
                </a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md inline-flex items-center transition">
                    <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Transaksi
                </button>
            </div>
        </form>
    </div>
</div>

<?php 
echo '</div></main>';
include '../includes/footer.php'; 
?>
