<?php
$page_title = "Tambah Menu";
include 'admin_header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize($_POST['nama'] ?? '');
    $kategori = sanitize($_POST['kategori'] ?? '');
    $harga = intval($_POST['harga'] ?? 0);
    $deskripsi = sanitize($_POST['deskripsi'] ?? '');
    $badge = !empty($_POST['badge']) ? sanitize($_POST['badge']) : null;
    $status = sanitize($_POST['status'] ?? 'tersedia');

    if (!$nama || !$kategori || $harga <= 0) {
        $error = 'Nama, kategori, dan harga wajib diisi dengan benar.';
    } else {
        $gambar_nama = null;
        // Upload gambar
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $ext_allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            $size = $_FILES['gambar']['size'];

            if (!in_array($ext, $ext_allowed)) {
                $error = 'Format gambar harus jpg, jpeg, png, atau webp.';
            } elseif ($size > 2 * 1024 * 1024) {
                $error = 'Ukuran gambar maksimal 2 MB.';
            } else {
                $gambar_nama = 'menu_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
                $upload_dir = __DIR__ . '/../assets/uploads/';
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
                if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $gambar_nama)) {
                    $error = 'Gagal mengunggah gambar.';
                    $gambar_nama = null;
                }
            }
        }

        if (!$error) {
            $stmt = $koneksi->prepare("INSERT INTO menu (nama, kategori, harga, deskripsi, badge, status, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssissss", $nama, $kategori, $harga, $deskripsi, $badge, $status, $gambar_nama);
            if ($stmt->execute()) {
                $_SESSION['flash'] = 'Menu "' . $nama . '" berhasil ditambahkan.';
                redirect(BASE_URL . 'admin/dashboard.php');
            } else {
                $error = 'Gagal menyimpan menu: ' . $koneksi->error;
            }
            $stmt->close();
        }
    }
}
?>

<div class="mb-7">
    <a href="dashboard.php" class="text-sm text-gray-500 hover:text-primary inline-flex items-center gap-1 mb-2">
        <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Dashboard
    </a>
    <h1 class="text-2xl md:text-3xl font-semibold tracking-tight">Tambah Menu Baru</h1>
    <p class="text-sm text-gray-500 mt-1">Lengkapi detail menu yang ingin ditambahkan</p>
</div>

<?php if ($error): ?>
    <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
        <i class="fa-solid fa-circle-exclamation mr-1"></i><?= $error ?>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-3 gap-6">
    <!-- Main -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <h3 class="font-semibold mb-5">Informasi Menu</h3>
            <div class="space-y-4">
                <div>
                    <label class="label-modern">Nama Menu *</label>
                    <input type="text" name="nama" required class="input-modern" placeholder="Mis. Wagyu Steak Premium">
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="label-modern">Kategori *</label>
                        <select name="kategori" required class="input-modern">
                            <option value="">Pilih kategori</option>
                            <option value="Makanan">Makanan</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Dessert">Dessert</option>
                        </select>
                    </div>
                    <div>
                        <label class="label-modern">Harga (Rp) *</label>
                        <input type="number" name="harga" required min="1000" step="1000" class="input-modern" placeholder="50000">
                    </div>
                </div>
                <div>
                    <label class="label-modern">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="input-modern" placeholder="Deskripsi singkat tentang menu ini..."></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <h3 class="font-semibold mb-5">Pengaturan</h3>
            <div class="space-y-4">
                <div>
                    <label class="label-modern">Badge (Opsional)</label>
                    <select name="badge" class="input-modern">
                        <option value="">Tanpa badge</option>
                        <option value="Populer">🔥 Populer</option>
                        <option value="Pedas">🌶️ Pedas</option>
                        <option value="Vegetarian">🌿 Vegetarian</option>
                        <option value="Diskon">🏷️ Diskon</option>
                    </select>
                </div>
                <div>
                    <label class="label-modern">Status</label>
                    <select name="status" class="input-modern">
                        <option value="tersedia">Tersedia</option>
                        <option value="habis">Habis</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <h3 class="font-semibold mb-4">Gambar Menu</h3>
            <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-primary transition cursor-pointer" onclick="document.getElementById('gambar-input').click()">
                <i class="fa-solid fa-cloud-arrow-up text-3xl text-primary opacity-50 mb-2"></i>
                <p class="text-sm font-medium">Klik untuk upload</p>
                <p class="text-xs text-gray-500 mt-1">JPG, PNG, WEBP. Maks 2 MB</p>
                <input id="gambar-input" type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="hidden" onchange="previewImg(this)">
                <img id="preview" class="hidden mt-4 rounded-lg w-full">
            </div>
        </div>

        <div class="flex flex-col gap-2">
            <button type="submit" class="btn-primary justify-center">
                <i class="fa-solid fa-check"></i> Simpan Menu
            </button>
            <a href="dashboard.php" class="btn-outline justify-center text-sm">Batal</a>
        </div>
    </div>
</form>

<script>
    function previewImg(input) {
        if (input.files && input.files[0]) {
            const r = new FileReader();
            r.onload = e => {
                const img = document.getElementById('preview');
                img.src = e.target.result;
                img.classList.remove('hidden');
            };
            r.readAsDataURL(input.files[0]);
        }
    }
</script>

<?php include 'admin_footer.php'; ?>
