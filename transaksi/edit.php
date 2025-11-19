<?php
// transaksi/edit.php
require_once '../auth/auth.php';
require_once '../config/database.php';

$page_title = "Edit Transaksi";
$error = '';
$transaksi_id = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id'];

if (!$transaksi_id) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM transaksi WHERE id = ? AND user_id = ?");
$stmt->execute([$transaksi_id, $user_id]);
$transaksi = $stmt->fetch();

if (!$transaksi) {
    $_SESSION['message'] = "Transaksi tidak ditemukan atau Anda tidak memiliki akses.";
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jenis = $_POST['jenis'];
    $deskripsi = trim($_POST['deskripsi']);
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    if (empty($jenis) || empty($deskripsi) || empty($jumlah) || empty($tanggal)) {
        $error = "Semua field wajib diisi.";
    } elseif (!is_numeric($jumlah) || $jumlah <= 0) {
        $error = "Jumlah harus berupa angka positif.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE transaksi SET jenis = ?, deskripsi = ?, jumlah = ?, tanggal = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$jenis, $deskripsi, $jumlah, $tanggal, $transaksi_id, $user_id]);

            $_SESSION['message'] = "Transaksi berhasil diperbarui.";
            header("Location: index.php");
            exit();
        } catch (PDOException $e) {
            $error = "Gagal memperbarui transaksi: " . $e->getMessage();
        }
    }
}

include '../includes/header.php';
?>

<div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h1 class="text-xl font-bold text-gray-800">Edit Transaksi</h1>
            <p class="mt-1 text-sm text-gray-600">Perbarui detail transaksi di bawah ini.</p>
        </div>
        <form action="edit.php?id=<?php echo $transaksi['id']; ?>" method="POST" class="p-6 space-y-6 bg-gray-50">
            <?php if ($error): ?>
                <div class="rounded-md bg-red-50 p-4">
                    <p class="text-sm font-medium text-red-800"><?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <div>
                <label for="jenis" class="block text-sm font-medium text-gray-700">Jenis Transaksi</label>
                <select id="jenis" name="jenis" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="pemasukan" <?php echo $transaksi['jenis'] == 'pemasukan' ? 'selected' : ''; ?>>Pemasukan</option>
                    <option value="pengeluaran" <?php echo $transaksi['jenis'] == 'pengeluaran' ? 'selected' : ''; ?>>Pengeluaran</option>
                </select>
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <div class="mt-1">
                    <input type="text" id="deskripsi" name="deskripsi" required value="<?php echo htmlspecialchars($transaksi['deskripsi']); ?>" class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                </div>
            </div>

            <div>
                <label for="jumlah" class="block text-sm font-medium text-gray-700">Jumlah (Rp)</label>
                <div class="mt-1">
                    <input type="number" id="jumlah" name="jumlah" step="1" required value="<?php echo htmlspecialchars($transaksi['jumlah']); ?>" class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                </div>
            </div>

            <div>
                <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal</label>
                <div class="mt-1">
                    <input type="date" id="tanggal" name="tanggal" value="<?php echo htmlspecialchars($transaksi['tanggal']); ?>" required class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                </div>
            </div>

            <div class="flex justify-end space-x-4 pt-4 border-t border-gray-200">
                <a href="index.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-md inline-flex items-center transition">
                    Batal
                </a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md inline-flex items-center transition">
                    <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Update Transaksi
                </button>
            </div>
        </form>
    </div>
</div>

<?php 
// Menutup tag dari header
echo '</div></main>';
include '../includes/footer.php'; 
?>
