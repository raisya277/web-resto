<?php
require_once __DIR__ . '/config/koneksi.php';
$current_page = basename($_SERVER['PHP_SELF']);
$user_logged_in = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' — ' : '' ?>Nasya & Co. — Modern Dining Experience</title>
    <meta name="description" content="Nasya & Co. menghadirkan pengalaman kuliner premium dengan cita rasa modern dan suasana elegan.">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#050D98',
                        'primary-dark': '#030875',
                        'primary-light': '#BAD7F3',
                        cream: '#F6ECDD',
                        ink: '#1F2937',
                    },
                    fontFamily: {
                        sans: ['Poppins', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css">

    <!-- AOS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
    <script>window.BASE_URL = '<?= BASE_URL ?>';</script>
</head>
<body class="bg-white text-ink">

<!-- ============== NAVBAR ============== -->
<nav id="navbar" class="navbar-glass fixed top-0 left-0 right-0 z-40 transition-shadow duration-300">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="flex items-center justify-between h-16 md:h-18">
            <!-- Logo -->
            <a href="<?= BASE_URL ?>index.php" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-white shadow-md">
                    <i class="fa-solid fa-utensils text-sm"></i>
                </div>
                <span class="font-semibold text-lg tracking-tight">Nasya & Co.</span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-8">
                <a href="<?= BASE_URL ?>index.php" class="nav-link text-sm font-medium <?= $current_page === 'index.php' ? 'active' : '' ?>">Beranda</a>
                <a href="<?= BASE_URL ?>menu.php" class="nav-link text-sm font-medium <?= $current_page === 'menu.php' ? 'active' : '' ?>">Menu</a>
                <a href="<?= BASE_URL ?>reservasi.php" class="nav-link text-sm font-medium <?= $current_page === 'reservasi.php' ? 'active' : '' ?>">Reservasi</a>
                <a href="<?= BASE_URL ?>index.php#testimoni" class="nav-link text-sm font-medium">Testimoni</a>
                <a href="<?= BASE_URL ?>index.php#faq" class="nav-link text-sm font-medium">FAQ</a>
            </div>

            <!-- Right Side -->
            <div class="flex items-center gap-2 md:gap-3">
                <!-- Cart -->
                <button id="cart-btn" class="relative w-10 h-10 rounded-xl border border-gray-200 hover:border-primary hover:text-primary transition flex items-center justify-center">
                    <i class="fa-solid fa-bag-shopping text-sm"></i>
                    <span class="cart-badge absolute -top-1.5 -right-1.5 bg-primary text-white text-[10px] font-semibold w-5 h-5 rounded-full items-center justify-center" style="display: none;">0</span>
                </button>

                <?php if ($user_logged_in): ?>
                    <div class="hidden md:flex items-center gap-2 px-3 py-2 rounded-xl border border-gray-200">
                        <div class="w-7 h-7 rounded-full bg-primary-light text-primary flex items-center justify-center text-xs font-semibold">
                            <?= strtoupper(substr($_SESSION['user_nama'] ?? 'U', 0, 1)) ?>
                        </div>
                        <span class="text-sm font-medium"><?= htmlspecialchars($_SESSION['user_nama'] ?? '') ?></span>
                        <a href="<?= BASE_URL ?>logout.php" class="text-gray-400 hover:text-red-500 ml-1" title="Logout">
                            <i class="fa-solid fa-right-from-bracket text-xs"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>login.php" class="hidden md:inline-flex btn-outline text-sm py-2 px-4">Masuk</a>
                    <a href="<?= BASE_URL ?>register.php" class="hidden md:inline-flex btn-primary text-sm py-2 px-4">Daftar</a>
                <?php endif; ?>

                <!-- Mobile Toggle -->
                <button id="mobile-menu-btn" class="md:hidden w-10 h-10 rounded-xl border border-gray-200 flex items-center justify-center">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden pb-4 pt-2 border-t border-gray-100 mt-2">
            <div class="flex flex-col gap-1">
                <a href="<?= BASE_URL ?>index.php" class="px-4 py-2.5 rounded-lg hover:bg-cream text-sm">Beranda</a>
                <a href="<?= BASE_URL ?>menu.php" class="px-4 py-2.5 rounded-lg hover:bg-cream text-sm">Menu</a>
                <a href="<?= BASE_URL ?>reservasi.php" class="px-4 py-2.5 rounded-lg hover:bg-cream text-sm">Reservasi</a>
                <a href="<?= BASE_URL ?>index.php#faq" class="px-4 py-2.5 rounded-lg hover:bg-cream text-sm">FAQ</a>
                <div class="flex gap-2 mt-3 px-4">
                    <?php if ($user_logged_in): ?>
                        <a href="<?= BASE_URL ?>logout.php" class="btn-outline flex-1 justify-center text-sm">Keluar</a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>login.php" class="btn-outline flex-1 justify-center text-sm">Masuk</a>
                        <a href="<?= BASE_URL ?>register.php" class="btn-primary flex-1 justify-center text-sm">Daftar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</nav>
<!-- Spacer for fixed navbar -->
<div class="h-16 md:h-18"></div>
