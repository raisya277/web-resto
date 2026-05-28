<?php
require_once __DIR__ . '/../config/koneksi.php';

// Redirect ke login jika belum login
if (!isset($_SESSION['admin_id']) && basename($_SERVER['PHP_SELF']) !== 'login.php') {
    header('Location: ' . BASE_URL . 'admin/login.php');
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' — ' : '' ?>Admin Nasya & Co.</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { primary: '#050D98', 'primary-dark': '#030875', 'primary-light': '#BAD7F3', cream: '#F6ECDD', ink: '#1F2937' },
                    fontFamily: { sans: ['Poppins', 'sans-serif'] }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body class="bg-gray-50 text-ink">

<?php if (isset($_SESSION['admin_id'])): ?>
<!-- ============== SIDEBAR ============== -->
<aside id="sidebar" class="sidebar">
    <div class="p-5 border-b border-gray-100">
        <a href="<?= BASE_URL ?>admin/dashboard.php" class="flex items-center gap-2.5">
            <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-white shadow-md">
                <i class="fa-solid fa-utensils"></i>
            </div>
            <div>
                <div class="font-semibold tracking-tight">Nasya & Co.</div>
                <div class="text-[10px] text-gray-400 uppercase tracking-wider">Admin Panel</div>
            </div>
        </a>
    </div>

    <nav class="p-3 flex-1">
        <div class="text-[10px] uppercase tracking-wider text-gray-400 px-3 mb-2">Utama</div>
        <a href="<?= BASE_URL ?>admin/dashboard.php" class="sidebar-link <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        <a href="<?= BASE_URL ?>admin/dashboard.php?tab=menu" class="sidebar-link <?= in_array($current_page, ['tambah_menu.php', 'edit_menu.php']) ? 'active' : '' ?>">
            <i class="fa-solid fa-utensils"></i> Kelola Menu
        </a>
        <a href="<?= BASE_URL ?>admin/pesanan.php" class="sidebar-link <?= $current_page === 'pesanan.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-bag-shopping"></i> Pesanan
        </a>
        <a href="<?= BASE_URL ?>admin/reservasi.php" class="sidebar-link <?= $current_page === 'reservasi.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-calendar-check"></i> Reservasi
        </a>

        <div class="text-[10px] uppercase tracking-wider text-gray-400 px-3 mb-2 mt-6">Lainnya</div>
        <a href="<?= BASE_URL ?>index.php" target="_blank" class="sidebar-link">
            <i class="fa-solid fa-up-right-from-square"></i> Lihat Website
        </a>
        <a href="<?= BASE_URL ?>admin/logout.php" class="sidebar-link text-red-500 hover:!bg-red-50">
            <i class="fa-solid fa-right-from-bracket"></i> Keluar
        </a>
    </nav>

    <div class="p-4 border-t border-gray-100">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-primary-light text-primary flex items-center justify-center text-sm font-semibold">
                <?= strtoupper(substr($_SESSION['admin_nama'] ?? 'A', 0, 1)) ?>
            </div>
            <div class="min-w-0">
                <div class="text-sm font-medium truncate"><?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin') ?></div>
                <div class="text-xs text-gray-400">Administrator</div>
            </div>
        </div>
    </div>
</aside>

<!-- Mobile toggle -->
<button id="sidebar-toggle" class="md:hidden fixed top-4 left-4 z-50 w-10 h-10 rounded-xl bg-white border border-gray-200 shadow flex items-center justify-center">
    <i class="fa-solid fa-bars"></i>
</button>
<?php endif; ?>

<main class="<?= isset($_SESSION['admin_id']) ? 'admin-content' : '' ?>">
