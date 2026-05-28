<?php
require_once 'config/koneksi.php';

if (isset($_SESSION['user_id'])) redirect(BASE_URL . 'index.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Email dan password wajib diisi.';
    } else {
        $stmt = $koneksi->prepare("SELECT id, nama, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nama'] = $user['nama'];
                $_SESSION['user_email'] = $user['email'];
                redirect(BASE_URL . 'index.php');
            } else {
                $error = 'Email atau password salah.';
            }
        } else {
            $error = 'Email atau password salah.';
        }
        $stmt->close();
    }
}

$page_title = "Masuk";
include 'header.php';
?>

<section class="py-12 md:py-20 bg-gradient-to-b from-cream/30 to-white min-h-[70vh] flex items-center">
    <div class="max-w-md mx-auto w-full px-5">
        <div class="bg-white border border-gray-200 rounded-2xl p-8 shadow-sm" data-aos="fade-up">
            <div class="text-center mb-7">
                <div class="inline-flex w-14 h-14 rounded-2xl bg-primary text-white items-center justify-center shadow-md mb-4">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <h1 class="text-2xl font-semibold tracking-tight">Selamat datang kembali</h1>
                <p class="text-sm text-gray-500 mt-1">Masuk untuk melanjutkan pesanan Anda</p>
            </div>

            <?php if ($error): ?>
                <div class="mb-5 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                    <i class="fa-solid fa-circle-exclamation mr-1"></i><?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="label-modern">Email</label>
                    <input type="email" name="email" required autofocus class="input-modern" placeholder="email@example.com">
                </div>
                <div>
                    <label class="label-modern">Password</label>
                    <input type="password" name="password" required class="input-modern" placeholder="••••••••">
                </div>
                <button type="submit" class="btn-primary w-full justify-center">Masuk</button>
            </form>

            <div class="divider-fancy"><i class="fa-solid fa-utensils text-xs"></i></div>

            <p class="text-sm text-gray-500 text-center">
                Belum punya akun?
                <a href="<?= BASE_URL ?>register.php" class="text-primary font-medium hover:underline">Daftar gratis</a>
            </p>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
