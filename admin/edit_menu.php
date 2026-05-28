<?php
$page_title = "Edit Menu";
require_once '../config/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'ID menu tidak valid.'];
    redirect(BASE_URL . 'admin/dashboard.php');
}

$stmt = $koneksi->prepare("SELECT * FROM menu WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$menu = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$menu) {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Menu tidak ditemukan.'];
    redirect(BASE_URL . 'admin/dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama       = trim($_POST['nama'] ?? '');
    $kategori   = trim($_POST['kategori'] ?? '');
    $harga      = (int)($_POST['harga'] ?? 0);
    $deskripsi  = trim($_POST['deskripsi'] ?? '');
    $badge      = trim($_POST['badge'] ?? '');
    $status     = trim($_POST['status'] ?? 'tersedia');
    $gambar_lama = $menu['gambar'];
    $gambar_baru = $gambar_lama;

    if ($nama === '') $errors[] = 'Nama menu wajib diisi.';
    if (!in_array($kategori, ['Makanan', 'Minuman', 'Dessert'])) $errors[] = 'Kategori tidak valid.';
    if ($harga <= 0) $errors[] = 'Harga harus lebih dari 0.';
    if (!in_array($status, ['tersedia', 'habis'])) $errors[] = 'Status tidak valid.';

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
        $file_name = $_FILES['gambar']['name'];
        $file_tmp  = $_FILES['gambar']['tmp_name'];
        $file_size = $_FILES['gambar']['size'];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_ext)) {
            $errors[] = 'Format gambar harus jpg, jpeg, png, atau webp.';
        } elseif ($file_size > 2 * 1024 * 1024) {
            $errors[] = 'Ukuran gambar maksimal 2MB.';
        } else {
            $new_name = 'menu_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            $upload_dir = __DIR__ . '/../assets/uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            if (move_uploaded_file($file_tmp, $upload_dir . $new_name)) {
                if ($gambar_lama && file_exists($upload_dir . $gambar_lama)) {
                    @unlink($upload_dir . $gambar_lama);
                }
                $gambar_baru = $new_name;
            } else {
                $errors[] = 'Gagal upload gambar.';
            }
        }
    }

    if (empty($errors)) {
        // 8 params: nama(s), kategori(s), harga(i), deskripsi(s), badge(s), status(s), gambar(s), id(i)
        $stmt = $koneksi->prepare("UPDATE menu SET nama=?, kategori=?, harga=?, deskripsi=?, badge=?, status=?, gambar=? WHERE id=?");
        $stmt->bind_param("ssissssi", $nama, $kategori, $harga, $deskripsi, $badge, $status, $gambar_baru, $id);
        if ($stmt->execute()) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Menu berhasil diperbarui.'];
            $stmt->close();
            redirect(BASE_URL . 'admin/dashboard.php');
        } else {
            $errors[] = 'Gagal memperbarui menu: ' . $koneksi->error;
        }
        $stmt->close();
    }

    $menu['nama'] = $nama;
    $menu['kategori'] = $kategori;
    $menu['harga'] = $harga;
    $menu['deskripsi'] = $deskripsi;
    $menu['badge'] = $badge;
    $menu['status'] = $status;
    $menu['gambar'] = $gambar_baru;
}

include 'admin_header.php';
?>

<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-ink">Edit Menu</h1>
        <p class="text-gray-500 mt-1">Perbarui detail menu makanan.</p>
    </div>
    <a href="<?= BASE_URL ?>admin/dashboard.php" class="btn-outline">
        <i class="fa-solid fa-arrow-left mr-2"></i>Kembali
    </a>
</div>

<?php if (!empty($errors)): ?>
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6">
    <ul class="list-disc list-inside text-sm">
        <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
            <h2 class="text-lg font-semibold mb-4 text-ink">Informasi Menu</h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Menu *</label>
                    <input type="text" name="nama" required value="<?= htmlspecialchars($menu['nama']) ?>" class="input-modern" placeholder="cth: Wagyu Steak Premium">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori *</label>
                    <select name="kategori" required class="input-modern">
                        <option value="Makanan" <?= $menu['kategori']==='Makanan'?'selected':'' ?>>Makanan</option>
                        <option value="Minuman" <?= $menu['kategori']==='Minuman'?'selected':'' ?>>Minuman</option>
                        <option value="Dessert" <?= $menu['kategori']==='Dessert'?'selected':'' ?>>Dessert</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp) *</label>
                    <input type="number" name="harga" required min="0" value="<?= (int)$menu['harga'] ?>" class="input-modern" placeholder="cth: 125000">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="input-modern" placeholder="Deskripsi singkat menu..."><?= htmlspecialchars($menu['deskripsi']) ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
            <h2 class="text-lg font-semibold mb-4 text-ink">Pengaturan</h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Badge</label>
                    <select name="badge" class="input-modern">
                        <option value="" <?= $menu['badge']===''?'selected':'' ?>>— Tanpa Badge —</option>
                        <option value="Populer" <?= $menu['badge']==='Populer'?'selected':'' ?>>🔥 Populer</option>
                        <option value="Pedas" <?= $menu['badge']==='Pedas'?'selected':'' ?>>🌶️ Pedas</option>
                        <option value="Vegetarian" <?= $menu['badge']==='Vegetarian'?'selected':'' ?>>🥬 Vegetarian</option>
                        <option value="Diskon" <?= $menu['badge']==='Diskon'?'selected':'' ?>>🏷️ Diskon</option>
                        <option value="Premium" <?= $menu['badge']==='Premium'?'selected':'' ?>>⭐ Premium</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                    <select name="status" required class="input-modern">
                        <option value="tersedia" <?= $menu['status']==='tersedia'?'selected':'' ?>>✓ Tersedia</option>
                        <option value="habis" <?= $menu['status']==='habis'?'selected':'' ?>>✗ Habis</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
            <h2 class="text-lg font-semibold mb-4 text-ink">Gambar Menu</h2>
            <?php if ($menu['gambar']): ?>
                <div class="mb-3">
                    <p class="text-xs text-gray-500 mb-2">Gambar saat ini:</p>
                    <img src="<?= BASE_URL ?>assets/uploads/<?= htmlspecialchars($menu['gambar']) ?>" alt="" class="w-full h-40 object-cover rounded-xl border border-gray-200">
                </div>
            <?php endif; ?>
            <label class="block">
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center cursor-pointer hover:border-primary transition">
                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-400 mb-2"></i>
                    <p class="text-sm text-gray-600">Klik untuk ganti gambar</p>
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG, WEBP — Max 2MB</p>
                    <img id="img-preview" class="hidden mt-3 w-full h-40 object-cover rounded-lg" />
                </div>
                <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" class="hidden" id="input-gambar">
            </label>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary flex-1">
                <i class="fa-solid fa-save mr-2"></i>Simpan Perubahan
            </button>
            <a href="<?= BASE_URL ?>admin/dashboard.php" class="btn-outline">Batal</a>
        </div>
    </div>
</form>

<script>
const input = document.getElementById('input-gambar');
const preview = document.getElementById('img-preview');
input.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = ev => {
            preview.src = ev.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php include 'admin_footer.php'; ?>
