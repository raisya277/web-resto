<?php
$page_title = "Reservasi";
include 'header.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize($_POST['nama'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $hp = sanitize($_POST['nomor_hp'] ?? '');
    $tanggal = $_POST['tanggal'] ?? '';
    $jam = $_POST['jam'] ?? '';
    $tamu = intval($_POST['jumlah_tamu'] ?? 0);
    $catatan = sanitize($_POST['catatan'] ?? '');

    if (!$nama || !$email || !$hp || !$tanggal || !$jam || $tamu < 1) {
        $error = 'Semua field wajib diisi dengan benar.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strtotime($tanggal) < strtotime(date('Y-m-d'))) {
        $error = 'Tanggal reservasi tidak boleh tanggal lampau.';
    } else {
        $stmt = $koneksi->prepare("INSERT INTO reservasi (nama, email, nomor_hp, tanggal, jam, jumlah_tamu, catatan) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssis", $nama, $email, $hp, $tanggal, $jam, $tamu, $catatan);
        if ($stmt->execute()) {
            $success = true;
        } else {
            $error = 'Gagal menyimpan reservasi.';
        }
        $stmt->close();
    }
}
?>

<section class="py-12 md:py-20 bg-gradient-to-b from-cream/30 to-white">
    <div class="max-w-5xl mx-auto px-5 lg:px-8">

        <div class="text-center mb-10" data-aos="fade-up">
            <span class="section-tag">Reservasi</span>
            <h1 class="text-4xl md:text-5xl font-semibold tracking-tighter mb-4">
                Reservasi meja <span class="italic font-normal text-gradient">istimewa Anda</span>
            </h1>
            <p class="text-gray-600 max-w-xl mx-auto">
                Amankan tempat terbaik di Nasya & Co. untuk pengalaman bersantap yang tak terlupakan.
            </p>
        </div>

        <?php if ($success): ?>
            <div class="text-center py-14 bg-gradient-to-br from-primary-light to-cream rounded-3xl" data-aos="zoom-in">
                <div class="inline-flex w-20 h-20 rounded-full bg-white items-center justify-center text-green-500 mb-5 shadow-md">
                    <i class="fa-solid fa-circle-check text-4xl"></i>
                </div>
                <h2 class="text-2xl md:text-3xl font-semibold mb-3">Reservasi Terkirim!</h2>
                <p class="text-gray-600 max-w-md mx-auto mb-6">Kami akan menghubungi Anda melalui email/HP dalam waktu 1×24 jam untuk konfirmasi.</p>
                <div class="flex gap-3 justify-center flex-wrap">
                    <a href="<?= BASE_URL ?>index.php" class="btn-outline">Kembali ke Beranda</a>
                    <a href="<?= BASE_URL ?>reservasi.php" class="btn-primary">Reservasi Lagi</a>
                </div>
            </div>
        <?php else: ?>

            <div class="grid lg:grid-cols-3 gap-8" data-aos="fade-up">
                <!-- Info Card -->
                <div class="lg:col-span-1 space-y-4">
                    <div class="bg-primary text-white rounded-2xl p-6">
                        <h3 class="font-semibold mb-4 text-lg">Informasi</h3>
                        <ul class="space-y-4 text-sm">
                            <li class="flex gap-3">
                                <i class="fa-solid fa-clock mt-0.5 opacity-70"></i>
                                <div>
                                    <div class="font-medium">Jam Operasional</div>
                                    <div class="opacity-80 text-xs mt-0.5">10:00 — 22:00 setiap hari</div>
                                </div>
                            </li>
                            <li class="flex gap-3">
                                <i class="fa-solid fa-calendar mt-0.5 opacity-70"></i>
                                <div>
                                    <div class="font-medium">Konfirmasi 1×24 Jam</div>
                                    <div class="opacity-80 text-xs mt-0.5">Tim kami akan menghubungi Anda</div>
                                </div>
                            </li>
                            <li class="flex gap-3">
                                <i class="fa-solid fa-users mt-0.5 opacity-70"></i>
                                <div>
                                    <div class="font-medium">Maks. 20 Orang</div>
                                    <div class="opacity-80 text-xs mt-0.5">Untuk grup lebih besar, hubungi langsung</div>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="bg-cream/50 border border-gray-100 rounded-2xl p-6">
                        <i class="fa-solid fa-phone text-primary mb-2"></i>
                        <div class="text-xs text-gray-500">Hubungi langsung</div>
                        <div class="font-semibold">+62 271 123 456</div>
                    </div>
                </div>

                <!-- Form -->
                <div class="lg:col-span-2 bg-white border border-gray-200 rounded-2xl p-6 md:p-8">
                    <?php if ($error): ?>
                        <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                            <i class="fa-solid fa-circle-exclamation mr-2"></i><?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-5">
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="label-modern">Nama Lengkap *</label>
                                <input type="text" name="nama" required class="input-modern" placeholder="Nama Anda">
                            </div>
                            <div>
                                <label class="label-modern">Email *</label>
                                <input type="email" name="email" required class="input-modern" placeholder="email@example.com">
                            </div>
                            <div>
                                <label class="label-modern">Nomor HP *</label>
                                <input type="tel" name="nomor_hp" required class="input-modern" placeholder="08xxxxxxxxxx">
                            </div>
                            <div>
                                <label class="label-modern">Jumlah Tamu *</label>
                                <select name="jumlah_tamu" required class="input-modern">
                                    <option value="">Pilih jumlah</option>
                                    <?php for ($i = 1; $i <= 20; $i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?> orang</option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div>
                                <label class="label-modern">Tanggal *</label>
                                <input type="date" name="tanggal" required min="<?= date('Y-m-d') ?>" class="input-modern">
                            </div>
                            <div>
                                <label class="label-modern">Jam *</label>
                                <input type="time" name="jam" required min="10:00" max="21:30" class="input-modern">
                            </div>
                        </div>

                        <div>
                            <label class="label-modern">Catatan / Permintaan Khusus</label>
                            <textarea name="catatan" rows="3" class="input-modern" placeholder="Mis. perayaan ulang tahun, alergi tertentu, meja outdoor..."></textarea>
                        </div>

                        <button type="submit" class="btn-primary w-full sm:w-auto justify-center">
                            <i class="fa-solid fa-calendar-check"></i> Kirim Reservasi
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>
