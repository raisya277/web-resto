<?php
$page_title = "Checkout";
include 'header.php';

$error = '';
$success_order_id = null;
$success_nomor_meja = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama       = sanitize($_POST['nama'] ?? '');
    $nomor_meja = sanitize($_POST['nomor_meja'] ?? '');
    $hp         = sanitize($_POST['nomor_hp'] ?? '');
    $metode     = sanitize($_POST['metode_pembayaran'] ?? '');
    $catatan    = sanitize($_POST['catatan'] ?? '');
    $items_json = $_POST['items'] ?? '';

    $items = json_decode($items_json, true);

    if (!$nama || !$nomor_meja || !$metode) {
        $error = 'Nama, Nomor Meja, dan Metode Pembayaran wajib diisi.';
    } elseif (!is_array($items) || count($items) === 0) {
        $error = 'Keranjang kosong.';
    } else {
        $total = 0;
        foreach ($items as $it) {
            $total += intval($it['harga']) * intval($it['jumlah']);
        }

        $user_id = $_SESSION['user_id'] ?? null;
        $stmt = $koneksi->prepare("INSERT INTO orders (user_id, nama_pemesan, nomor_meja, nomor_hp, metode_pembayaran, total, catatan) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssis", $user_id, $nama, $nomor_meja, $hp, $metode, $total, $catatan);

        if ($stmt->execute()) {
            $order_id = $stmt->insert_id;

            $stmt_item = $koneksi->prepare("INSERT INTO order_items (order_id, menu_id, nama_menu, gambar, harga, quantity, subtotal, catatan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            foreach ($items as $it) {
                $menu_id    = intval($it['id']);
                $nama_menu  = $it['nama'];
                $gambar     = $it['gambar'] ?? '';
                $harga      = intval($it['harga']);
                $jumlah     = intval($it['jumlah']);
                $subtotal   = $harga * $jumlah;
                $catatan_i  = $it['catatan'] ?? '';
                $stmt_item->bind_param("iissiiss", $order_id, $menu_id, $nama_menu, $gambar, $harga, $jumlah, $subtotal, $catatan_i);
                $stmt_item->execute();
            }
            $stmt_item->close();
            $success_order_id = $order_id;
            $success_nomor_meja = $nomor_meja;
        } else {
            $error = 'Gagal menyimpan pesanan: ' . $koneksi->error;
        }
        $stmt->close();
    }
}
?>

<section class="py-12 md:py-16 bg-white min-h-[70vh]">
    <div class="max-w-5xl mx-auto px-5 lg:px-8">

        <?php if ($success_order_id): ?>
            <div class="text-center py-16 bg-gradient-to-br from-primary-light to-cream rounded-3xl">
                <div class="inline-flex w-20 h-20 rounded-full bg-white items-center justify-center text-green-500 mb-5 shadow-md">
                    <i class="fa-solid fa-circle-check text-4xl"></i>
                </div>
                <h1 class="text-3xl md:text-4xl font-semibold mb-3">Pesanan Berhasil!</h1>
                <p class="text-gray-600 max-w-md mx-auto mb-2">Terima kasih telah memesan di Nasya &amp; Co.</p>
                <div class="inline-flex flex-wrap items-center justify-center gap-3 my-4">
                    <span class="px-4 py-2 rounded-full bg-white shadow-sm text-sm">
                        Nomor Pesanan: <span class="font-semibold text-primary">#<?= str_pad($success_order_id, 5, '0', STR_PAD_LEFT) ?></span>
                    </span>
                    <span class="px-4 py-2 rounded-full bg-primary text-white text-sm font-semibold shadow-sm">
                        <i class="fa-solid fa-chair mr-1"></i> Meja <?= htmlspecialchars($success_nomor_meja) ?>
                    </span>
                </div>
                <p class="text-sm text-gray-500 mb-6 max-w-md mx-auto">
                    Pesanan akan segera disiapkan dan diantar langsung ke meja Anda. Mohon tetap di tempat duduk.
                </p>
                <div class="flex gap-3 justify-center flex-wrap">
                    <a href="<?= BASE_URL ?>index.php" class="btn-outline">Kembali ke Beranda</a>
                    <a href="<?= BASE_URL ?>menu.php" class="btn-primary">Pesan Lagi</a>
                </div>
            </div>
            <script>localStorage.removeItem('restaurant_cart');</script>

        <?php else: ?>
            <div class="mb-8">
                <span class="section-tag">Checkout</span>
                <h1 class="text-3xl md:text-4xl font-semibold tracking-tight">Selesaikan Pesanan</h1>
                <p class="text-gray-500 mt-2">Isi data berikut. Pesanan akan diantar langsung ke meja Anda.</p>
            </div>

            <?php if ($error): ?>
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                    <i class="fa-solid fa-circle-exclamation mr-2"></i><?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" id="checkout-form" class="grid lg:grid-cols-3 gap-8">
                <input type="hidden" name="items" id="items-input">

                <div class="lg:col-span-2 space-y-6">
                    <!-- Info Meja & Pemesan -->
                    <div class="bg-white border border-gray-200 rounded-2xl p-6">
                        <h3 class="font-semibold mb-5 flex items-center gap-2">
                            <i class="fa-solid fa-chair text-primary"></i> Informasi Meja &amp; Pemesan
                        </h3>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label class="label-modern">Nomor Meja *</label>
                                <input type="text" name="nomor_meja" required class="input-modern text-lg font-semibold tracking-wider" placeholder="cth: 12 / A5 / VIP-1" maxlength="10">
                                <p class="text-xs text-gray-500 mt-1.5"><i class="fa-solid fa-circle-info mr-1"></i> Lihat nomor meja pada papan kecil di meja Anda.</p>
                            </div>
                            <div>
                                <label class="label-modern">Nama Lengkap *</label>
                                <input type="text" name="nama" required class="input-modern" value="<?= htmlspecialchars($_SESSION['user_nama'] ?? '') ?>" placeholder="Nama pemesan">
                            </div>
                            <div>
                                <label class="label-modern">Nomor HP</label>
                                <input type="tel" name="nomor_hp" class="input-modern" placeholder="08xxxxxxxxxx (opsional)">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="label-modern">Catatan untuk Dapur</label>
                                <input type="text" name="catatan" class="input-modern" placeholder="cth: tidak pedas, tanpa bawang, alergi seafood...">
                            </div>
                        </div>
                    </div>

                    <!-- Metode Pembayaran -->
                    <div class="bg-white border border-gray-200 rounded-2xl p-6">
                        <h3 class="font-semibold mb-5 flex items-center gap-2">
                            <i class="fa-solid fa-wallet text-primary"></i> Metode Pembayaran
                        </h3>
                        <div class="grid sm:grid-cols-2 gap-3">
                            <?php
                            $methods = [
                                'tunai'    => ['Bayar di Kasir', 'fa-money-bill-wave'],
                                'transfer' => ['Transfer Bank',  'fa-building-columns'],
                                'qris'     => ['QRIS',            'fa-qrcode'],
                                'kartu'    => ['Kartu Debit/Kredit', 'fa-credit-card'],
                            ];
                            foreach ($methods as $key => $m):
                            ?>
                                <label class="flex items-center gap-3 p-4 rounded-xl border border-gray-200 cursor-pointer hover:border-primary has-[:checked]:border-primary has-[:checked]:bg-primary-light/40 transition">
                                    <input type="radio" name="metode_pembayaran" value="<?= $key ?>" required class="accent-primary">
                                    <i class="fa-solid <?= $m[1] ?> text-primary"></i>
                                    <span class="text-sm font-medium"><?= $m[0] ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <p class="text-xs text-gray-500 mt-4"><i class="fa-solid fa-circle-info mr-1"></i> Pembayaran dapat diselesaikan di kasir setelah menikmati hidangan.</p>
                    </div>
                </div>

                <!-- Ringkasan -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24 bg-cream/40 border border-gray-200 rounded-2xl p-6">
                        <h3 class="font-semibold mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-receipt text-primary"></i> Ringkasan Pesanan
                        </h3>
                        <div id="checkout-summary" class="space-y-3 pb-4 border-b border-gray-200 max-h-80 overflow-y-auto"></div>
                        <div class="space-y-2 py-4 border-b border-gray-200 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Subtotal</span>
                                <span id="sum-subtotal">Rp 0</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Biaya Layanan</span>
                                <span class="text-green-600">Gratis</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center pt-4 mb-5">
                            <span class="font-semibold">Total</span>
                            <span id="sum-total" class="text-xl font-bold text-primary">Rp 0</span>
                        </div>
                        <button type="submit" class="btn-primary w-full justify-center">
                            Konfirmasi Pesanan <i class="fa-solid fa-check"></i>
                        </button>
                    </div>
                </div>
            </form>

            <script>
                function renderCheckoutSummary() {
                    const cart = getCart();
                    const sum = document.getElementById('checkout-summary');
                    const subtotalEl = document.getElementById('sum-subtotal');
                    const totalEl = document.getElementById('sum-total');
                    const itemsInput = document.getElementById('items-input');

                    if (cart.length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Keranjang kosong',
                            text: 'Silakan pilih menu terlebih dahulu.',
                            confirmButtonColor: '#050D98'
                        }).then(() => window.location.href = '<?= BASE_URL ?>menu.php');
                        return;
                    }

                    const BASE = '<?= BASE_URL ?>';
                    sum.innerHTML = cart.map(item => {
                        const imgHTML = item.gambar
                            ? `<img src="${BASE}assets/uploads/${item.gambar}" alt="" class="w-14 h-14 rounded-lg object-cover flex-shrink-0 border border-gray-200">`
                            : `<div class="w-14 h-14 rounded-lg bg-gradient-to-br from-cream to-primary-light flex items-center justify-center flex-shrink-0 border border-gray-100">
                                  <i class="fa-solid fa-utensils text-primary opacity-50"></i>
                               </div>`;
                        return `
                        <div class="flex gap-3 text-sm">
                            ${imgHTML}
                            <div class="flex-1 min-w-0">
                                <div class="font-medium text-ink truncate">${item.nama}</div>
                                <div class="text-xs text-gray-500">${item.jumlah}× · ${rupiah(item.harga)}</div>
                                ${item.catatan ? `<div class="text-xs text-gray-400 italic truncate">${item.catatan}</div>` : ''}
                            </div>
                            <div class="font-semibold text-sm text-ink whitespace-nowrap">${rupiah(item.harga * item.jumlah)}</div>
                        </div>`;
                    }).join('');

                    const total = cart.reduce((s, i) => s + (i.harga * i.jumlah), 0);
                    subtotalEl.textContent = rupiah(total);
                    totalEl.textContent = rupiah(total);
                    itemsInput.value = JSON.stringify(cart);
                }
                document.addEventListener('DOMContentLoaded', renderCheckoutSummary);
            </script>
        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>
