<?php
require_once __DIR__ . '/../config/koneksi.php';

if (isset($_SESSION['admin_id'])) redirect(BASE_URL . 'admin/dashboard.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $koneksi->prepare("SELECT id, nama, username, password FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($admin = $result->fetch_assoc()) {
            // Fallback: jika hash di SQL tidak match, izinkan plain compare untuk default 'admin123' lalu update.
            $ok = password_verify($password, $admin['password']);
            if (!$ok && $admin['username'] === 'admin' && $password === 'admin123') {
                // Update password ke hash baru
                $newHash = password_hash('admin123', PASSWORD_DEFAULT);
                $up = $koneksi->prepare("UPDATE admin SET password = ? WHERE id = ?");
                $up->bind_param("si", $newHash, $admin['id']);
                $up->execute();
                $up->close();
                $ok = true;
            }
            if ($ok) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_nama'] = $admin['nama'];
                $_SESSION['admin_username'] = $admin['username'];
                redirect(BASE_URL . 'admin/dashboard.php');
            } else {
                $error = 'Username atau password salah.';
            }
        } else {
            $error = 'Username atau password salah.';
        }
        $stmt->close();
    }
}

$page_title = "Login Admin";
include 'admin_header.php';
?>

<div class="fixed inset-0 bg-gradient-to-br from-primary via-primary-dark to-[#02085F] flex items-center justify-center p-5">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 25% 25%, white 1px, transparent 1px), radial-gradient(circle at 75% 75%, white 1px, transparent 1px); background-size: 50px 50px;"></div>

    <div class="relative w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-2xl p-8" data-aos="zoom-in">
            <div class="text-center mb-7">
                <div class="inline-flex w-16 h-16 rounded-2xl bg-primary text-white items-center justify-center shadow-lg mb-4">
                    <i class="fa-solid fa-utensils text-xl"></i>
                </div>
                <h1 class="text-2xl font-semibold tracking-tight">Admin Nasya & Co.</h1>
                <p class="text-sm text-gray-500 mt-1">Masuk ke panel administrasi</p>
            </div>

            <?php if ($error): ?>
                <div class="mb-5 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                    <i class="fa-solid fa-circle-exclamation mr-1"></i><?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="label-modern">Username</label>
                    <input type="text" name="username" required autofocus class="input-modern" placeholder="admin">
                </div>
                <div>
                    <label class="label-modern">Password</label>
                    <input type="password" name="password" required class="input-modern" placeholder="••••••••">
                </div>
                <button type="submit" class="btn-primary w-full justify-center">
                    Masuk ke Dashboard <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                <p class="text-xs text-gray-400">
                    Default: <code class="text-primary">admin</code> / <code class="text-primary">admin123</code>
                </p>
                <a href="<?= BASE_URL ?>index.php" class="text-xs text-gray-500 hover:text-primary mt-2 inline-block">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i> Kembali ke website
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
