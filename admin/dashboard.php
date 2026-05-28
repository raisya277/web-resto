<?php
$page_title = "Dashboard";
include 'admin_header.php';

// Statistik
$stat_menu = $koneksi->query("SELECT COUNT(*) as c FROM menu")->fetch_assoc()['c'];
$stat_pesanan = $koneksi->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$stat_pending = $koneksi->query("SELECT COUNT(*) as c FROM orders WHERE status = 'pending'")->fetch_assoc()['c'];
$stat_reservasi = $koneksi->query("SELECT COUNT(*) as c FROM reservasi WHERE status = 'pending'")->fetch_assoc()['c'];
$stat_revenue = $koneksi->query("SELECT COALESCE(SUM(total), 0) as t FROM orders WHERE status != 'dibatalkan'")->fetch_assoc()['t'];

// Menu list
$kategori = $_GET['kategori'] ?? 'semua';
$sql = "SELECT * FROM menu";
if ($kategori !== 'semua') {
    $sql .= " WHERE kategori = '" . $koneksi->real_escape_string($kategori) . "'";
}
$sql .= " ORDER BY id DESC";
$menu_list = $koneksi->query($sql);

// Flash message
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<div class="mb-7">
    <h1 class="text-2xl md:text-3xl font-semibold tracking-tight">Dashboard</h1>
    <p class="text-sm text-gray-500 mt-1">Selamat datang kembali, <?= htmlspecialchars($_SESSION['admin_nama']) ?> 👋</p>
</div>

<?php if ($flash): ?>
    <div class="flash-msg mb-5 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm transition-opacity">
        <i class="fa-solid fa-circle-check mr-1"></i> <?= htmlspecialchars($flash) ?>
    </div>
<?php endif; ?>

<!-- Stats Cards -->
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-7">
    <div class="stat-card" data-aos="fade-up">
        <div class="flex items-start justify-between mb-3">
            <div class="w-11 h-11 rounded-xl bg-primary-light text-primary flex items-center justify-center">
                <i class="fa-solid fa-utensils"></i>
            </div>
            <span class="text-xs text-gray-400">Total</span>
        </div>
        <div class="text-2xl font-bold"><?= $stat_menu ?></div>
        <div class="text-xs text-gray-500 mt-1">Menu tersedia</div>
    </div>

    <div class="stat-card" data-aos="fade-up" data-aos-delay="80">
        <div class="flex items-start justify-between mb-3">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            <span class="text-xs <?= $stat_pending > 0 ? 'text-amber-600 font-medium' : 'text-gray-400' ?>">
                <?= $stat_pending > 0 ? $stat_pending . ' pending' : 'Total' ?>
            </span>
        </div>
        <div class="text-2xl font-bold"><?= $stat_pesanan ?></div>
        <div class="text-xs text-gray-500 mt-1">Total pesanan</div>
    </div>

    <div class="stat-card" data-aos="fade-up" data-aos-delay="160">
        <div class="flex items-start justify-between mb-3">
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <span class="text-xs text-gray-400">Pending</span>
        </div>
        <div class="text-2xl font-bold"><?= $stat_reservasi ?></div>
        <div class="text-xs text-gray-500 mt-1">Reservasi baru</div>
    </div>

    <div class="stat-card" data-aos="fade-up" data-aos-delay="240">
        <div class="flex items-start justify-between mb-3">
            <div class="w-11 h-11 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <span class="text-xs text-gray-400">Pendapatan</span>
        </div>
        <div class="text-2xl font-bold"><?= rupiah($stat_revenue) ?></div>
        <div class="text-xs text-gray-500 mt-1">Total revenue</div>
    </div>
</div>

<!-- Menu Management -->
<div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="p-5 md:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100">
        <div>
            <h2 class="text-lg font-semibold">Kelola Menu</h2>
            <p class="text-xs text-gray-500 mt-1">Tambah, edit, atau hapus menu makanan</p>
        </div>
        <a href="<?= BASE_URL ?>admin/tambah_menu.php" class="btn-primary text-sm">
            <i class="fa-solid fa-plus"></i> Tambah Menu
        </a>
    </div>

    <!-- Filter -->
    <div class="px-5 md:px-6 py-4 border-b border-gray-100 flex gap-2 overflow-x-auto">
        <?php
        $filters = ['semua' => 'Semua', 'Makanan' => 'Makanan', 'Minuman' => 'Minuman', 'Dessert' => 'Dessert'];
        foreach ($filters as $key => $label):
            $active = $kategori === $key ? 'active' : '';
        ?>
            <a href="?kategori=<?= $key ?>" class="tab-btn <?= $active ?> text-xs whitespace-nowrap"><?= $label ?></a>
        <?php endforeach; ?>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 md:px-6 py-3 text-xs uppercase tracking-wider text-gray-500 font-semibold">Menu</th>
                    <th class="text-left px-4 py-3 text-xs uppercase tracking-wider text-gray-500 font-semibold">Kategori</th>
                    <th class="text-left px-4 py-3 text-xs uppercase tracking-wider text-gray-500 font-semibold">Harga</th>
                    <th class="text-left px-4 py-3 text-xs uppercase tracking-wider text-gray-500 font-semibold">Badge</th>
                    <th class="text-left px-4 py-3 text-xs uppercase tracking-wider text-gray-500 font-semibold">Status</th>
                    <th class="text-right px-4 md:px-6 py-3 text-xs uppercase tracking-wider text-gray-500 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if ($menu_list && $menu_list->num_rows > 0): ?>
                    <?php while ($m = $menu_list->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 md:px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-lg bg-cream flex items-center justify-center flex-shrink-0 overflow-hidden">
                                        <?php if ($m['gambar']): ?>
                                            <img src="<?= BASE_URL ?>assets/uploads/<?= htmlspecialchars($m['gambar']) ?>" class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <i class="fa-solid fa-utensils text-primary opacity-40 text-sm"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-medium truncate max-w-[200px]"><?= htmlspecialchars($m['nama']) ?></div>
                                        <div class="text-xs text-gray-500 truncate max-w-[200px]"><?= htmlspecialchars(substr($m['deskripsi'], 0, 50)) ?>...</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-gray-600"><?= $m['kategori'] ?></td>
                            <td class="px-4 py-4 font-medium"><?= rupiah($m['harga']) ?></td>
                            <td class="px-4 py-4">
                                <?php if ($m['badge']): ?>
                                    <span class="badge badge-<?= strtolower($m['badge']) ?>"><?= $m['badge'] ?></span>
                                <?php else: ?>
                                    <span class="text-gray-300 text-xs">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-4">
                                <?php if ($m['status'] === 'tersedia'): ?>
                                    <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-green-50 text-green-700 text-xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Tersedia
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-gray-100 text-gray-600 text-xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Habis
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 md:px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="<?= BASE_URL ?>admin/edit_menu.php?id=<?= $m['id'] ?>" class="w-8 h-8 rounded-lg hover:bg-primary-light text-primary flex items-center justify-center transition" title="Edit">
                                        <i class="fa-solid fa-pen text-xs"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>admin/hapus_menu.php?id=<?= $m['id'] ?>" data-nama="<?= htmlspecialchars($m['nama']) ?>" class="btn-hapus w-8 h-8 rounded-lg hover:bg-red-50 text-red-500 flex items-center justify-center transition" title="Hapus">
                                        <i class="fa-solid fa-trash text-xs"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <i class="fa-solid fa-utensils text-3xl mb-2 opacity-30"></i>
                            <p class="text-sm">Belum ada menu. <a href="tambah_menu.php" class="text-primary font-medium">Tambah menu pertama →</a></p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
