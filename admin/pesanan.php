<?php
$page_title = "Pesanan";
require_once '../config/koneksi.php';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $order_id = (int)($_POST['order_id'] ?? 0);
    $new_status = trim($_POST['status'] ?? '');
    $valid_status = ['pending', 'diproses', 'disajikan', 'selesai', 'dibatalkan'];

    if ($order_id > 0 && in_array($new_status, $valid_status)) {
        $stmt = $koneksi->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
        if ($stmt->execute()) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Status pesanan diperbarui.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Gagal memperbarui status.'];
        }
        $stmt->close();
    }
    redirect(BASE_URL . 'admin/pesanan.php');
}

// Filter
$filter_status = $_GET['status'] ?? 'semua';
$where = '';
if ($filter_status !== 'semua') {
    $where = "WHERE status = '" . $koneksi->real_escape_string($filter_status) . "'";
}

$orders_query = $koneksi->query("SELECT * FROM orders $where ORDER BY created_at DESC");

// Fetch all order items
$items_by_order = [];
$items_query = $koneksi->query("SELECT * FROM order_items");
if ($items_query) {
    while ($it = $items_query->fetch_assoc()) {
        $items_by_order[$it['order_id']][] = $it;
    }
}

// Status counts
$counts = ['semua' => 0, 'pending' => 0, 'diproses' => 0, 'disajikan' => 0, 'selesai' => 0, 'dibatalkan' => 0];
$res = $koneksi->query("SELECT status, COUNT(*) AS c FROM orders GROUP BY status");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $counts[$row['status']] = (int)$row['c'];
        $counts['semua'] += (int)$row['c'];
    }
}

include 'admin_header.php';
?>

<div class="mb-6">
    <h1 class="text-2xl md:text-3xl font-bold text-ink">Kelola Pesanan</h1>
    <p class="text-gray-500 mt-1">Pantau dan kelola seluruh pesanan dine-in dari setiap meja.</p>
</div>

<?php if (isset($_SESSION['flash'])): ?>
<div class="flash-message bg-<?= $_SESSION['flash']['type']==='success'?'green':'red' ?>-50 border border-<?= $_SESSION['flash']['type']==='success'?'green':'red' ?>-200 text-<?= $_SESSION['flash']['type']==='success'?'green':'red' ?>-700 px-4 py-3 rounded-xl mb-6">
    <i class="fa-solid fa-<?= $_SESSION['flash']['type']==='success'?'circle-check':'circle-exclamation' ?> mr-2"></i>
    <?= htmlspecialchars($_SESSION['flash']['msg']) ?>
</div>
<?php unset($_SESSION['flash']); endif; ?>

<!-- Status filter pills -->
<div class="flex flex-wrap gap-2 mb-6">
    <?php
    $pills = [
        'semua'      => 'Semua',
        'pending'    => 'Pending',
        'diproses'   => 'Diproses',
        'disajikan'  => 'Disajikan',
        'selesai'    => 'Selesai',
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

<!-- Orders table -->
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <?php if ($orders_query && $orders_query->num_rows > 0): ?>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-cream border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-gray-700">ID</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Meja</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Pemesan</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Item</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Total</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Bayar</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Tanggal</th>
                    <th class="px-4 py-3 text-center font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php while ($order = $orders_query->fetch_assoc()):
                    $items = $items_by_order[$order['id']] ?? [];
                    $status_colors = [
                        'pending'    => 'bg-yellow-100 text-yellow-700',
                        'diproses'   => 'bg-blue-100 text-blue-700',
                        'disajikan'  => 'bg-indigo-100 text-indigo-700',
                        'selesai'    => 'bg-green-100 text-green-700',
                        'dibatalkan' => 'bg-red-100 text-red-700',
                    ];
                    $sc = $status_colors[$order['status']] ?? 'bg-gray-100 text-gray-700';
                ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-mono text-primary font-semibold whitespace-nowrap">
                        #<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?>
                    </td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary text-white text-xs font-semibold">
                            <i class="fa-solid fa-chair"></i>
                            <?= htmlspecialchars($order['nomor_meja']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <p class="font-semibold text-ink"><?= htmlspecialchars($order['nama_pemesan']) ?></p>
                        <?php if (!empty($order['nomor_hp'])): ?>
                        <p class="text-xs text-gray-500"><?= htmlspecialchars($order['nomor_hp']) ?></p>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3">
                        <button type="button" class="text-primary hover:underline text-xs" onclick="document.getElementById('detail-<?= $order['id'] ?>').classList.toggle('hidden')">
                            <?= count($items) ?> item <i class="fa-solid fa-chevron-down ml-1"></i>
                        </button>
                    </td>
                    <td class="px-4 py-3 font-semibold text-ink whitespace-nowrap"><?= rupiah($order['total']) ?></td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center gap-1 text-xs">
                            <i class="fa-solid fa-<?= $order['metode_pembayaran']==='tunai'?'money-bill':($order['metode_pembayaran']==='transfer'?'building-columns':($order['metode_pembayaran']==='qris'?'qrcode':'credit-card')) ?>"></i>
                            <?= ucfirst($order['metode_pembayaran']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-medium <?= $sc ?>">
                            <?= ucfirst($order['status']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-xs whitespace-nowrap">
                        <?= date('d M Y', strtotime($order['created_at'])) ?><br>
                        <?= date('H:i', strtotime($order['created_at'])) ?>
                    </td>
                    <td class="px-4 py-3">
                        <form method="POST" class="flex items-center gap-1">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <select name="status" onchange="this.form.submit()" class="text-xs px-2 py-1 border border-gray-200 rounded-lg focus:outline-none focus:border-primary">
                                <option value="pending" <?= $order['status']==='pending'?'selected':'' ?>>Pending</option>
                                <option value="diproses" <?= $order['status']==='diproses'?'selected':'' ?>>Diproses</option>
                                <option value="disajikan" <?= $order['status']==='disajikan'?'selected':'' ?>>Disajikan</option>
                                <option value="selesai" <?= $order['status']==='selesai'?'selected':'' ?>>Selesai</option>
                                <option value="dibatalkan" <?= $order['status']==='dibatalkan'?'selected':'' ?>>Dibatalkan</option>
                            </select>
                        </form>
                    </td>
                </tr>
                <tr id="detail-<?= $order['id'] ?>" class="hidden bg-cream/40">
                    <td colspan="9" class="px-6 py-4">
                        <div class="grid md:grid-cols-3 gap-4">
                            <div class="md:col-span-2">
                                <h4 class="font-semibold text-sm text-ink mb-3"><i class="fa-solid fa-receipt mr-1 text-primary"></i> Detail Item Pesanan</h4>
                                <div class="space-y-2">
                                    <?php foreach ($items as $it): ?>
                                    <div class="flex items-center gap-3 bg-white rounded-lg p-2 border border-gray-100">
                                        <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-cream to-primary-light flex items-center justify-center overflow-hidden flex-shrink-0">
                                            <?php if (!empty($it['gambar']) && file_exists(__DIR__ . '/../assets/uploads/' . $it['gambar'])): ?>
                                                <img src="<?= BASE_URL ?>assets/uploads/<?= htmlspecialchars($it['gambar']) ?>" alt="" class="w-full h-full object-cover">
                                            <?php else: ?>
                                                <i class="fa-solid fa-utensils text-primary opacity-50"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="font-medium text-sm text-ink truncate"><?= htmlspecialchars($it['nama_menu']) ?></p>
                                            <p class="text-xs text-gray-500"><?= rupiah($it['harga']) ?> × <?= (int)$it['quantity'] ?></p>
                                            <?php if (!empty($it['catatan'])): ?>
                                            <p class="text-xs text-gray-400 italic mt-0.5">"<?= htmlspecialchars($it['catatan']) ?>"</p>
                                            <?php endif; ?>
                                        </div>
                                        <span class="font-semibold text-sm whitespace-nowrap"><?= rupiah($it['subtotal']) ?></span>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="bg-white rounded-lg p-3 border border-gray-100">
                                    <p class="text-xs text-gray-500 mb-1"><i class="fa-solid fa-chair mr-1 text-primary"></i> Nomor Meja</p>
                                    <p class="font-semibold text-ink">Meja <?= htmlspecialchars($order['nomor_meja']) ?></p>
                                </div>
                                <?php if (!empty($order['catatan'])): ?>
                                <div class="bg-white rounded-lg p-3 border border-gray-100">
                                    <p class="text-xs text-gray-500 mb-1"><i class="fa-solid fa-note-sticky mr-1 text-primary"></i> Catatan Dapur</p>
                                    <p class="text-sm italic text-gray-700">"<?= htmlspecialchars($order['catatan']) ?>"</p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="text-center py-16">
        <div class="w-20 h-20 mx-auto bg-cream rounded-full flex items-center justify-center mb-4">
            <i class="fa-solid fa-bag-shopping text-3xl text-primary/40"></i>
        </div>
        <h3 class="text-lg font-semibold text-ink mb-1">Belum ada pesanan</h3>
        <p class="text-sm text-gray-500">Pesanan dari pelanggan akan muncul di sini.</p>
    </div>
    <?php endif; ?>
</div>

<?php include 'admin_footer.php'; ?>
