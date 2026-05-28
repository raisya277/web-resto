<?php
$page_title = "Menu";
include 'header.php';

$kategori_filter = isset($_GET['kategori']) ? $_GET['kategori'] : 'semua';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

$sql = "SELECT * FROM menu WHERE status = 'tersedia'";
if ($kategori_filter !== 'semua') {
    $sql .= " AND kategori = '" . $koneksi->real_escape_string($kategori_filter) . "'";
}
if ($search) {
    $sql .= " AND nama LIKE '%" . $koneksi->real_escape_string($search) . "%'";
}
$sql .= " ORDER BY id DESC";
$result = $koneksi->query($sql);
?>

<!-- ============== HEADER MENU ============== -->
<section class="bg-gradient-to-b from-cream/50 to-white pt-12 pb-10">
    <div class="max-w-7xl mx-auto px-5 lg:px-8 text-center" data-aos="fade-up">
        <span class="section-tag">Nasya & Co. Menu</span>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-semibold tracking-tighter mb-4">
            Hidangan yang <span class="text-gradient italic font-normal">menggugah selera.</span>
        </h1>
        <p class="text-gray-600 max-w-xl mx-auto">
            Pilih dari berbagai hidangan signature kami yang diracik oleh chef berpengalaman.
        </p>
    </div>
</section>

<!-- ============== FILTER & SEARCH ============== -->
<section class="sticky top-16 md:top-18 z-30 bg-white/80 backdrop-blur-md border-b border-gray-100 py-4">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
            <!-- Tabs -->
            <div class="flex gap-2 overflow-x-auto pb-1 -mx-1 px-1">
                <?php
                $tabs = [
                    'semua' => ['label' => 'Semua', 'icon' => 'fa-bars-staggered'],
                    'Makanan' => ['label' => 'Makanan', 'icon' => 'fa-bowl-food'],
                    'Minuman' => ['label' => 'Minuman', 'icon' => 'fa-mug-saucer'],
                    'Dessert' => ['label' => 'Dessert', 'icon' => 'fa-ice-cream'],
                ];
                foreach ($tabs as $key => $tab):
                    $active = $kategori_filter === $key ? 'active' : '';
                ?>
                    <a href="?kategori=<?= $key ?>" class="tab-btn <?= $active ?> flex-shrink-0">
                        <i class="fa-solid <?= $tab['icon'] ?> text-xs mr-1.5"></i><?= $tab['label'] ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Search -->
            <form method="GET" class="flex gap-2 items-center">
                <input type="hidden" name="kategori" value="<?= $kategori_filter ?>">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari menu..." class="input-modern pl-9 text-sm w-full md:w-64">
                </div>
            </form>
        </div>
    </div>
</section>

<!-- ============== MENU GRID ============== -->
<section class="py-10 md:py-14 bg-white">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <?php if ($result && $result->num_rows > 0): ?>
            <div class="text-sm text-gray-500 mb-6"><?= $result->num_rows ?> menu ditemukan</div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                <?php $i = 0; while ($menu = $result->fetch_assoc()): ?>
                    <div class="card-modern cursor-pointer" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 60 ?>"
                         onclick='openMenuDetail(<?= json_encode($menu) ?>)'>
                        <div class="card-image relative">
                            <?php if ($menu['gambar']): ?>
                                <img src="<?= BASE_URL ?>assets/uploads/<?= htmlspecialchars($menu['gambar']) ?>" alt="<?= htmlspecialchars($menu['nama']) ?>">
                            <?php else: ?>
                                <div class="card-image-placeholder">
                                    <i class="fa-solid <?= $menu['kategori'] === 'Minuman' ? 'fa-mug-saucer' : ($menu['kategori'] === 'Dessert' ? 'fa-ice-cream' : 'fa-utensils') ?>"></i>
                                </div>
                            <?php endif; ?>
                            <?php if ($menu['badge']): ?>
                                <span class="absolute top-3 left-3 badge badge-<?= strtolower($menu['badge']) ?>">
                                    <?= $menu['badge'] === 'Pedas' ? '<i class="fa-solid fa-pepper-hot text-[10px]"></i>' : '' ?>
                                    <?= $menu['badge'] === 'Populer' ? '<i class="fa-solid fa-fire text-[10px]"></i>' : '' ?>
                                    <?= $menu['badge'] === 'Vegetarian' ? '<i class="fa-solid fa-leaf text-[10px]"></i>' : '' ?>
                                    <?= $menu['badge'] === 'Diskon' ? '<i class="fa-solid fa-tag text-[10px]"></i>' : '' ?>
                                    <?= $menu['badge'] ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-3 mb-1">
                                <h3 class="font-semibold text-base leading-snug"><?= htmlspecialchars($menu['nama']) ?></h3>
                                <span class="text-[10px] text-gray-400 uppercase tracking-wider mt-0.5 flex-shrink-0"><?= $menu['kategori'] ?></span>
                            </div>
                            <p class="text-xs text-gray-500 line-clamp-2 mb-3 leading-relaxed"><?= htmlspecialchars($menu['deskripsi']) ?></p>
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-primary"><?= rupiah($menu['harga']) ?></span>
                                <button class="w-9 h-9 rounded-full bg-primary text-white flex items-center justify-center hover:bg-primary-dark transition shadow-md">
                                    <i class="fa-solid fa-plus text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php $i++; endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-20">
                <div class="inline-flex w-20 h-20 rounded-full bg-cream items-center justify-center text-primary mb-4">
                    <i class="fa-solid fa-utensils text-2xl opacity-40"></i>
                </div>
                <h3 class="text-lg font-semibold mb-1">Menu tidak ditemukan</h3>
                <p class="text-sm text-gray-500">Coba kata kunci atau kategori lain.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>
