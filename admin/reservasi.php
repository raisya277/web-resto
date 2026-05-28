<?php
$page_title = "Reservasi";
require_once '../config/koneksi.php';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $rid = (int)($_POST['reservasi_id'] ?? 0);
    $new_status = trim($_POST['status'] ?? '');
    $valid_status = ['pending', 'dikonfirmasi', 'selesai', 'dibatalkan'];

    if ($rid > 0 && in_array($new_status, $valid_status)) {
        $stmt = $koneksi->prepare("UPDATE reservasi SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $rid);
        if ($stmt->execute()) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Status reservasi diperbarui.'];
        }
        $stmt->close();
    }
    redirect(BASE_URL . 'admin/reservasi.php');
}

// Filter
$filter_status = $_GET['status'] ?? 'semua';
$where = '';
if ($filter_status !== 'semua') {
    $where = "WHERE status = '" . $koneksi->real_escape_string($filter_status) . "'";
}

$res_query = $koneksi->query("SELECT * FROM reservasi $where ORDER BY tanggal DESC, jam DESC");

// Counts
$counts = ['semua' => 0, 'pending' => 0, 'dikonfirmasi' => 0, 'selesai' => 0, 'dibatalkan' => 0];
$res = $koneksi->query("SELECT status, COUNT(*) AS c FROM reservasi GROUP BY status");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $counts[$row['status']] = (int)$row['c'];
        $counts['semua'] += (int)$row['c'];
    }
}

include 'admin_header.php';
?>

<div class="mb-6">
    <h1 class="text-2xl md:text-3xl font-bold text-ink">Kelola Reservasi</h1>
    <p class="text-gray-500 mt-1">Daftar reservasi meja dari pelanggan.</p>
</div>

<?php if (isset($_SESSION['flash'])): ?>
<div class="flash-message bg-<?= $_SESSION['flash']['type']==='success'?'green':'red' ?>-50 border border-<?= $_SESSION['flash']['type']==='success'?'green':'red' ?>-200 text-<?= $_SESSION['flash']['type']==='success'?'green':'red' ?>-700 px-4 py-3 rounded-xl mb-6">
    <i class="fa-solid fa-circle-check mr-2"></i>
    <?= htmlspecialchars($_SESSION['flash']['msg']) ?>
</div>
<?php unset($_SESSION['flash']); endif; ?>

<!-- Filter pills -->
<div class="flex flex-wrap gap-2 mb-6">
    <?php
    $pills = [
        'semua' => 'Semua',
        'pending' => 'Pending',
        'dikonfirmasi' => 'Dikonfirmasi',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];
    foreach ($pills as $key => $label):
        $active = $filter_status === $key;
    ?>
    <a href="?status=<?= $key ?>" class="px-4 py-2 rounded-xl text-sm font-medium transition <?= $active ? 'bg-primary text-white shadow-md' : 'bg-white border border-gray-200 text-gray-700 hover:border-primary' ?>">
        <?= $label ?>
        <span class="ml-1 px-2 py-0.5 rounded-full text-xs <?= $active ? 'bg-white/20' : 'bg-gray-100' ?>">
            <?= $counts[$key] ?? 0 ?>
        </span>
    </a>
    <?php endforeach; ?>
</div>

<!-- Reservations grid -->
<?php if ($res_query && $res_query->num_rows > 0): ?>
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    <?php while ($r = $res_query->fetch_assoc()):
        $status_colors = [
            'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'border' => 'border-yellow-200'],
            'dikonfirmasi' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'border' => 'border-green-200'],
            'selesai' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'border' => 'border-blue-200'],
            'dibatalkan' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'border' => 'border-red-200'],
        ];
        $sc = $status_colors[$r['status']] ?? $status_colors['pending'];
    ?>
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold">
                    <?= strtoupper(substr($r['nama'], 0, 1)) ?>
                </div>
                <div>
                    <p class="font-semibold text-ink"><?= htmlspecialchars($r['nama']) ?></p>
                    <p class="text-xs text-gray-500"><?= htmlspecialchars($r['nomor_hp']) ?></p>
                </div>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-medium <?= $sc['bg'] ?> <?= $sc['text'] ?>">
                <?= ucfirst($r['status']) ?>
            </span>
        </div>
        <div class="p-5 space-y-3">
            <div class="grid grid-cols-2 gap-3 text-sm">
                <div class="bg-cream/60 rounded-lg p-3">
                    <p class="text-xs text-gray-500 mb-1"><i class="fa-solid fa-calendar mr-1"></i> Tanggal</p>
                    <p class="font-semibold text-ink"><?= date('d M Y', strtotime($r['tanggal'])) ?></p>
                </div>
                <div class="bg-cream/60 rounded-lg p-3">
                    <p class="text-xs text-gray-500 mb-1"><i class="fa-solid fa-clock mr-1"></i> Jam</p>
                    <p class="font-semibold text-ink"><?= htmlspecialchars(substr($r['jam'], 0, 5)) ?></p>
                </div>
            </div>
            <div class="flex items-center justify-between text-sm py-2 border-b border-gray-100">
                <span class="text-gray-500"><i class="fa-solid fa-users mr-1"></i> Jumlah Tamu</span>
                <span class="font-semibold text-ink"><?= (int)$r['jumlah_tamu'] ?> orang</span>
            </div>
            <div class="flex items-center justify-between text-sm py-2 border-b border-gray-100">
                <span class="text-gray-500"><i class="fa-solid fa-envelope mr-1"></i> Email</span>
                <span class="text-ink truncate ml-2 max-w-[60%] text-right"><?= htmlspecialchars($r['email']) ?></span>
            </div>
            <?php if (!empty($r['catatan'])): ?>
            <div class="text-sm">
                <p class="text-xs text-gray-500 mb-1"><i class="fa-solid fa-note-sticky mr-1"></i> Catatan:</p>
                <p class="italic text-gray-700 bg-gray-50 rounded-lg p-2 text-xs">"<?= htmlspecialchars($r['catatan']) ?>"</p>
            </div>
            <?php endif; ?>
            <form method="POST" class="pt-2">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="reservasi_id" value="<?= $r['id'] ?>">
                <label class="block text-xs font-medium text-gray-700 mb-1">Ubah Status:</label>
                <select name="status" onchange="this.form.submit()" class="input-modern text-sm">
                    <option value="pending" <?= $r['status']==='pending'?'selected':'' ?>>⏳ Pending</option>
                    <option value="dikonfirmasi" <?= $r['status']==='dikonfirmasi'?'selected':'' ?>>✓ Dikonfirmasi</option>
                    <option value="selesai" <?= $r['status']==='selesai'?'selected':'' ?>>✅ Selesai</option>
                    <option value="dibatalkan" <?= $r['status']==='dibatalkan'?'selected':'' ?>>✗ Dibatalkan</option>
                </select>
            </form>
        </div>
        <div class="bg-gray-50 px-5 py-2 text-xs text-gray-400">
            Dibuat: <?= date('d M Y H:i', strtotime($r['created_at'])) ?>
        </div>
    </div>
    <?php endwhile; ?>
</div>
<?php else: ?>
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm text-center py-16">
    <div class="w-20 h-20 mx-auto bg-cream rounded-full flex items-center justify-center mb-4">
        <i class="fa-solid fa-calendar-check text-3xl text-primary/40"></i>
    </div>
    <h3 class="text-lg font-semibold text-ink mb-1">Belum ada reservasi</h3>
    <p class="text-sm text-gray-500">Reservasi meja akan muncul di sini.</p>
</div>
<?php endif; ?>

<?php include 'admin_footer.php'; ?>
