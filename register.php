<?php
require_once 'config/koneksi.php';

if (isset($_SESSION['user_id'])) redirect(BASE_URL . 'index.php');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize($_POST['nama'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $hp = sanitize($_POST['nomor_hp'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if (!$nama || !$email || !$password) {
        $error = 'Nama, email, dan password wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        // Cek email duplikat
        $check = $koneksi->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $error = 'Email sudah terdaftar.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $koneksi->prepare("INSERT INTO users (nama, email, password, nomor_hp) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nama, $email, $hash, $hp);
            if ($stmt->execute()) {
                $success = 'Pendaftaran berhasil! Silakan masuk.';
            } else {
                $error = 'Gagal mendaftar.';
            }
            $stmt->close();
        }
        $check->close();
    }
}

$page_title = "Daftar";
include 'header.php';
?>

<section class="py-12 md:py-20 bg-gradient-to-b from-cream/30 to-white min-h-[70vh] flex items-center">
    <div class="max-w-md mx-auto w-full px-5">
        <div class="bg-white border border-gray-200 rounded-2xl p-8 shadow-sm" data-aos="fade-up">
            <div class="text-center mb-7">
                <div class="inline-flex w-14 h-14 rounded-2xl bg-primary text-white items-center justify-center shadow-md mb-4">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <h1 class="text-2xl font-semibold tracking-tight">Buat akun baru</h1>
                <p class="text-sm text-gray-500 mt-1">Bergabung dengan komunitas Nasya & Co.</p>
            </div>

            <?php if ($error): ?>
                <div class="mb-5 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                    <i class="fa-solid fa-circle-exclamation mr-1"></i><?= $error ?>
                </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="mb-5 p-3 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
                    <i class="fa-solid fa-circle-check mr-1"></i><?= $success ?>
                    <a href="login.php" class="font-medium underline ml-1">Masuk sekarang →</a>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="label-modern">Nama Lengkap</label>
                    <input type="text" name="nama" required class="input-modern" placeholder="Nama Anda">
                </div>
                <div>
                    <label class="label-modern">Email</label>
                    <input type="email" name="email" required class="input-modern" placeholder="email@example.com">
                </div>
                <div>
                    <label class="label-modern">Nomor HP</label>
                    <input type="tel" name="nomor_hp" class="input-modern" placeholder="08xxxxxxxxxx">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="label-modern">Password</label>
                        <input type="password" name="password" required minlength="6" class="input-modern" placeholder="Min. 6 karakter">
                    </div>
                    <div>
                        <label class="label-modern">Konfirmasi</label>
                        <input type="password" name="konfirmasi" required class="input-modern" placeholder="Ulangi password">
                    </div>
                </div>
                <button type="submit" class="btn-primary w-full justify-center">Daftar Sekarang</button>
            </form>

            <div class="divider-fancy"><i class="fa-solid fa-utensils text-xs"></i></div>

            <p class="text-sm text-gray-500 text-center">
                Sudah punya akun?
                <a href="<?= BASE_URL ?>login.php" class="text-primary font-medium hover:underline">Masuk</a>
            </p>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
