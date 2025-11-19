<?php
// auth/register.php
session_start();
require_once '../config/database.php';

// Composer Autoloader untuk PHPMailer
require '../vendor/autoload.php'; 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$page_title = "Register";
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = "Semua field wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        // Cek apakah email sudah terdaftar
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = "Email sudah terdaftar.";
        } else {

            // Buat token verifikasi
            $token = bin2hex(random_bytes(50));
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            try {
                // Insert user belum diverifikasi
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, token, is_verified) VALUES (?, ?, ?, ?, 0)");
                $stmt->execute([$name, $email, $hashed_password, $token]);

                // === KIRIM EMAIL VERIFIKASI ===
                $mail = new PHPMailer(true);

                try {
                    // Server settings
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;

                    // Ganti email & app password di sini!
                    $mail->Username   = 'emailanda@gmail.com';
                    $mail->Password   = 'app-password-anda';
                    
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port       = 587;

                    // Recipients
                    $mail->setFrom('EMAIL_GMAIL_KAMU@gmail.com', 'Moneta');
                    $mail->addAddress($email, $name);

                    // Email content
                    $verifyLink = "http://localhost/Moneta/auth/verify.php?token=" . $token;

                    $mail->isHTML(true);
                    $mail->Subject = 'Verifikasi Akun Moneta Anda';
                    $mail->Body    = "
                        <h3>Halo $name,</h3>
                        <p>Terima kasih telah mendaftar di <b>Moneta</b>.</p>
                        <p>Klik link berikut untuk memverifikasi akun Anda:</p>
                        <a href='$verifyLink'>$verifyLink</a>
                        <br><br>
                        <p>Jika Anda tidak merasa membuat akun, abaikan email ini.</p>
                    ";

                    $mail->send();
                    $_SESSION['message'] = "Registrasi berhasil! Periksa email untuk memverifikasi akun.";
                    header("Location: login.php");
                    exit();

                } catch (Exception $e) {
                    $error = "Gagal mengirim email verifikasi: {$mail->ErrorInfo}";
                }

            } catch (PDOException $e) {
                $error = "Registrasi gagal: " . $e->getMessage();
            }
        }
    }
}

include '../includes/header.php';
?>

<div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex min-h-full items-center justify-center py-8">
        <div class="w-full max-w-md space-y-8">
            <div>
                <h2 class="mt-6 text-center text-3xl font-bold tracking-tight text-gray-900">
                    Buat Akun Baru
                </h2>
            </div>

            <div class="bg-white py-8 px-4 shadow-lg sm:rounded-lg sm:px-10">
                <?php if ($message): ?>
                    <div class="mb-4 rounded-md bg-green-50 p-4">
                        <p class="text-sm font-medium text-green-800"><?php echo $message; ?></p>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="mb-4 rounded-md bg-red-50 p-4">
                        <p class="text-sm font-medium text-red-800"><?php echo $error; ?></p>
                    </div>
                <?php endif; ?>

                <form class="space-y-6" action="register.php" method="POST">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                        <div class="mt-1">
                            <input id="name" name="name" type="text" required
                                   class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Alamat Email</label>
                        <div class="mt-1">
                            <input id="email" name="email" type="email" autocomplete="email" required
                                   class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <div class="mt-1">
                            <input id="password" name="password" type="password" autocomplete="new-password" required
                                   class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                        </div>
                    </div>

                    <div>
                        <button type="submit"
                                class="flex w-full justify-center rounded-md border border-transparent bg-indigo-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Register
                        </button>
                    </div>
                </form>

                <p class="mt-6 text-center text-sm text-gray-600">
                    Sudah punya akun?
                    <a href="login.php" class="font-medium text-indigo-600 hover:text-indigo-500">Login di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php 
echo '</div></main>';
?>
