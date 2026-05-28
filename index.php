<?php
$page_title = "Beranda";
include 'header.php';

// Ambil menu populer (max 6)
$populer = $koneksi->query("SELECT * FROM menu WHERE badge = 'Populer' AND status = 'tersedia' LIMIT 6");
?>

<!-- ============== HERO SECTION ============== -->
<section class="hero-gradient relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-5 lg:px-8 pt-12 md:pt-20 pb-16 md:pb-24">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">

            <div data-aos="fade-up">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-gray-200 shadow-sm mb-6">
                    <span class="w-2 h-2 rounded-full bg-green-500 pulse-dot"></span>
                    <span class="text-xs font-medium text-gray-600">Buka sekarang — Reservasi tersedia</span>
                </div>

                <h1 class="text-5xl md:text-6xl lg:text-7xl font-semibold tracking-tighter leading-[1.05] mb-6">
                    Cita rasa premium,<br>
                    <span class="text-gradient italic font-normal">dirayakan setiap hari.</span>
                </h1>

                <p class="text-lg text-gray-600 leading-relaxed mb-8 max-w-lg">
                    Nasya & Co. menghadirkan pengalaman bersantap modern dengan bahan terbaik, racikan chef profesional, dan suasana yang membekas.
                </p>

                <div class="flex flex-wrap gap-3">
                    <a href="<?= BASE_URL ?>menu.php" class="btn-primary">
                        Lihat Menu <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="<?= BASE_URL ?>reservasi.php" class="btn-outline">
                        <i class="fa-solid fa-calendar-check"></i> Reservasi Meja
                    </a>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 mt-12 pt-8 border-t border-gray-200">
                    <div>
                        <div class="text-2xl md:text-3xl font-semibold text-primary">12K+</div>
                        <div class="text-xs text-gray-500 mt-1">Pelanggan setia</div>
                    </div>
                    <div>
                        <div class="text-2xl md:text-3xl font-semibold text-primary">4.9<span class="text-sm">/5</span></div>
                        <div class="text-xs text-gray-500 mt-1">Rating ulasan</div>
                    </div>
                    <div>
                        <div class="text-2xl md:text-3xl font-semibold text-primary">50+</div>
                        <div class="text-xs text-gray-500 mt-1">Menu signature</div>
                    </div>
                </div>
            </div>

            <div class="relative hero-image-wrap" data-aos="fade-left" data-aos-delay="200">
                <!-- Main image card -->
                <div class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-primary-light to-cream aspect-[4/5] shadow-xl">
                    <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=900&q=80"
                         alt="Menu spesial Nasya & Co."
                         class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/15 via-transparent to-transparent"></div>
                    <!-- Floating Badge -->
                    <div class="absolute top-6 left-6 bg-white/90 backdrop-blur-md rounded-2xl px-4 py-3 shadow-md">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-award text-primary"></i>
                            <div>
                                <div class="text-xs text-gray-500">Best Restaurant</div>
                                <div class="text-sm font-semibold">Solo 2024</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Floating card 1 -->
                <div class="absolute -bottom-6 -left-4 lg:-left-10 bg-white rounded-2xl p-4 shadow-xl border border-gray-100 w-56" data-aos="zoom-in" data-aos-delay="500">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-primary-light flex items-center justify-center text-primary">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Reservasi Meja</div>
                            <div class="text-sm font-semibold">Cepat &amp; Mudah</div>
                        </div>
                    </div>
                </div>

                <!-- Floating card 2 -->
                <div class="absolute -top-4 -right-2 lg:-right-8 bg-white rounded-2xl p-4 shadow-xl border border-gray-100 w-48" data-aos="zoom-in" data-aos-delay="400">
                    <div class="flex items-center gap-1 mb-1">
                        <i class="fa-solid fa-star text-amber-400 text-xs"></i>
                        <i class="fa-solid fa-star text-amber-400 text-xs"></i>
                        <i class="fa-solid fa-star text-amber-400 text-xs"></i>
                        <i class="fa-solid fa-star text-amber-400 text-xs"></i>
                        <i class="fa-solid fa-star text-amber-400 text-xs"></i>
                    </div>
                    <p class="text-xs text-gray-600">"Pengalaman bersantap yang luar biasa!"</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============== PROMO SECTION ============== -->
<section class="py-12 md:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="text-center mb-10" data-aos="fade-up">
            <span class="section-tag">Penawaran Spesial</span>
            <h2 class="section-title">Promo eksklusif minggu ini</h2>
        </div>

        <div class="swiper promo-swiper">
            <div class="swiper-wrapper pb-12">
                <div class="swiper-slide">
                    <div class="relative h-64 md:h-72 rounded-3xl overflow-hidden bg-gradient-to-br from-primary to-primary-dark p-8 md:p-10 flex flex-col justify-between text-white">
                        <div>
                            <span class="badge badge-premium">Limited</span>
                            <h3 class="text-2xl md:text-3xl font-semibold mt-3">Wagyu Weekend</h3>
                            <p class="text-sm md:text-base opacity-80 mt-2 max-w-xs">Diskon 25% untuk semua menu wagyu di akhir pekan ini.</p>
                        </div>
                        <a href="<?= BASE_URL ?>menu.php" class="text-sm font-medium inline-flex items-center gap-2 group">
                            Pesan Sekarang
                            <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition"></i>
                        </a>
                        <i class="fa-solid fa-fire absolute right-6 top-6 text-white/10" style="font-size: 8rem;"></i>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="relative h-64 md:h-72 rounded-3xl overflow-hidden bg-gradient-to-br from-cream to-primary-light p-8 md:p-10 flex flex-col justify-between">
                        <div>
                            <span class="badge badge-diskon">Diskon</span>
                            <h3 class="text-2xl md:text-3xl font-semibold mt-3">Happy Hour Coffee</h3>
                            <p class="text-sm md:text-base text-gray-600 mt-2 max-w-xs">Beli 2 gratis 1 untuk semua kopi setiap jam 14:00–17:00.</p>
                        </div>
                        <a href="<?= BASE_URL ?>menu.php" class="text-sm font-medium text-primary inline-flex items-center gap-2 group">
                            Lihat Menu
                            <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition"></i>
                        </a>
                        <i class="fa-solid fa-mug-hot absolute right-6 top-6 text-primary/10" style="font-size: 8rem;"></i>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="relative h-64 md:h-72 rounded-3xl overflow-hidden bg-gradient-to-br from-primary-light to-white border border-primary/10 p-8 md:p-10 flex flex-col justify-between">
                        <div>
                            <span class="badge badge-populer">Populer</span>
                            <h3 class="text-2xl md:text-3xl font-semibold mt-3">Family Bundle</h3>
                            <p class="text-sm md:text-base text-gray-600 mt-2 max-w-xs">Paket keluarga 4 orang mulai dari Rp 350.000 saja.</p>
                        </div>
                        <a href="<?= BASE_URL ?>menu.php" class="text-sm font-medium text-primary inline-flex items-center gap-2 group">
                            Pesan Bundle
                            <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition"></i>
                        </a>
                        <i class="fa-solid fa-people-roof absolute right-6 top-6 text-primary/10" style="font-size: 8rem;"></i>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- ============== MENU POPULER ============== -->
<section class="py-16 md:py-24 bg-cream/30">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 mb-12" data-aos="fade-up">
            <div>
                <span class="section-tag">Menu Pilihan</span>
                <h2 class="section-title">Yang paling sering dipesan</h2>
            </div>
            <a href="<?= BASE_URL ?>menu.php" class="btn-outline text-sm">
                Lihat Semua <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6">
            <?php if ($populer && $populer->num_rows > 0): ?>
                <?php $i = 0; while ($menu = $populer->fetch_assoc()): ?>
                    <div class="card-modern cursor-pointer" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>"
                         onclick='openMenuDetail(<?= json_encode($menu) ?>)'>
                        <div class="card-image">
                            <?php if ($menu['gambar']): ?>
                                <img src="<?= BASE_URL ?>assets/uploads/<?= htmlspecialchars($menu['gambar']) ?>" alt="<?= htmlspecialchars($menu['nama']) ?>">
                            <?php else: ?>
                                <div class="card-image-placeholder"><i class="fa-solid fa-utensils"></i></div>
                            <?php endif; ?>
                            <?php if ($menu['badge']): ?>
                                <span class="absolute top-3 left-3 badge badge-<?= strtolower($menu['badge']) ?>"><?= $menu['badge'] ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-3 mb-1">
                                <h3 class="font-semibold text-base"><?= htmlspecialchars($menu['nama']) ?></h3>
                                <span class="text-xs text-gray-400"><?= $menu['kategori'] ?></span>
                            </div>
                            <p class="text-xs text-gray-500 line-clamp-2 mb-3"><?= htmlspecialchars($menu['deskripsi']) ?></p>
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-primary"><?= rupiah($menu['harga']) ?></span>
                                <button class="w-9 h-9 rounded-full bg-primary text-white flex items-center justify-center hover:bg-primary-dark transition shadow-md">
                                    <i class="fa-solid fa-plus text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php $i++; endwhile; ?>
            <?php else: ?>
                <div class="col-span-3 text-center py-12 text-gray-400">Belum ada menu populer.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ============== ABOUT SECTION ============== -->
<section class="py-16 md:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            <div data-aos="fade-right">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-4">
                        <div class="aspect-square rounded-2xl bg-gradient-to-br from-primary-light to-primary/20 flex items-center justify-center">
                            <i class="fa-solid fa-fire text-primary text-5xl opacity-50"></i>
                        </div>
                        <div class="aspect-[4/5] rounded-2xl bg-gradient-to-br from-cream to-primary-light/50 flex items-center justify-center">
                            <i class="fa-solid fa-leaf text-primary text-5xl opacity-40"></i>
                        </div>
                    </div>
                    <div class="space-y-4 pt-10">
                        <div class="aspect-[4/5] rounded-2xl bg-gradient-to-br from-primary/15 to-cream flex items-center justify-center">
                            <i class="fa-solid fa-wine-glass text-primary text-5xl opacity-50"></i>
                        </div>
                        <div class="aspect-square rounded-2xl bg-gradient-to-br from-cream to-white border border-primary/10 flex items-center justify-center">
                            <i class="fa-solid fa-utensils text-primary text-5xl opacity-40"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div data-aos="fade-left">
                <span class="section-tag">Tentang Kami</span>
                <h2 class="section-title mb-6">Sebuah cerita tentang rasa & dedikasi.</h2>
                <p class="text-gray-600 leading-relaxed mb-5">
                    Sejak 2018, Nasya & Co. lahir dari kecintaan kami terhadap kuliner. Setiap hidangan diracik dengan bahan terbaik dari petani lokal, oleh chef yang telah mengasah keahliannya di berbagai restoran internasional.
                </p>
                <p class="text-gray-600 leading-relaxed mb-8">
                    Kami percaya bahwa makan bukan sekadar mengenyangkan, tetapi pengalaman yang menghubungkan orang-orang melalui rasa.
                </p>

                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-start gap-3 p-4 rounded-xl border border-gray-100">
                        <div class="w-10 h-10 rounded-lg bg-primary-light text-primary flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-seedling"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-sm">Bahan Segar</h4>
                            <p class="text-xs text-gray-500 mt-1">Langsung dari petani lokal pilihan</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 p-4 rounded-xl border border-gray-100">
                        <div class="w-10 h-10 rounded-lg bg-primary-light text-primary flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-sm">Chef Profesional</h4>
                            <p class="text-xs text-gray-500 mt-1">Pengalaman internasional</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============== TESTIMONI ============== -->
<section id="testimoni" class="py-16 md:py-24 bg-cream/30">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="section-tag">Testimoni</span>
            <h2 class="section-title">Apa kata mereka tentang Nasya & Co.</h2>
        </div>

        <div class="swiper testi-swiper">
            <div class="swiper-wrapper pb-12">
                <?php
                $testimoni = [
                    ['nama' => 'Andi Pratama', 'role' => 'Food Blogger', 'pesan' => 'Nasya & Co. adalah salah satu restoran terbaik di Solo. Cita rasanya konsisten, pelayanannya ramah, suasananya elegan.', 'inisial' => 'AP'],
                    ['nama' => 'Sari Wijaya', 'role' => 'Pelanggan Setia', 'pesan' => 'Saya selalu reservasi disini untuk acara penting. Tidak pernah mengecewakan, selalu spesial.', 'inisial' => 'SW'],
                    ['nama' => 'Budi Santoso', 'role' => 'Pengusaha', 'pesan' => 'Tempat favorit untuk meeting santai. Menu wagyu-nya luar biasa, espresso-nya juga premium.', 'inisial' => 'BS'],
                    ['nama' => 'Rina Permata', 'role' => 'Foodie', 'pesan' => 'Plating cantik, rasa autentik. Dessertnya wajib coba — tiramisu-nya benar-benar Italia.', 'inisial' => 'RP'],
                ];
                foreach ($testimoni as $t):
                ?>
                <div class="swiper-slide h-auto">
                    <div class="testimonial-card">
                        <div class="stars">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        </div>
                        <p class="text-gray-700 leading-relaxed mb-5 text-sm">"<?= $t['pesan'] ?>"</p>
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-primary text-white flex items-center justify-center font-semibold text-sm">
                                <?= $t['inisial'] ?>
                            </div>
                            <div>
                                <div class="font-semibold text-sm"><?= $t['nama'] ?></div>
                                <div class="text-xs text-gray-500"><?= $t['role'] ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- ============== FAQ ============== -->
<section id="faq" class="py-16 md:py-24 bg-white">
    <div class="max-w-3xl mx-auto px-5 lg:px-8">
        <div class="text-center mb-10" data-aos="fade-up">
            <span class="section-tag">FAQ</span>
            <h2 class="section-title">Pertanyaan yang sering ditanya</h2>
        </div>

        <div data-aos="fade-up">
            <?php
            $faqs = [
                ['q' => 'Apakah Nasya & Co. menerima reservasi?', 'a' => 'Ya, kami menerima reservasi setiap hari. Anda bisa melakukan reservasi melalui halaman reservasi di website ini minimal 2 jam sebelum kedatangan.'],
                ['q' => 'Apa saja metode pembayaran yang tersedia?', 'a' => 'Kami menerima pembayaran tunai, kartu debit/kredit (Visa & Mastercard), QRIS, dan transfer bank.'],
                ['q' => 'Apakah ada menu vegetarian?', 'a' => 'Tentu! Kami memiliki beragam menu vegetarian yang ditandai dengan badge "Vegetarian" pada halaman menu.'],
                ['q' => 'Bagaimana cara memesan menu di restoran?', 'a' => 'Pilih menu favorit Anda, tambahkan ke keranjang, lalu isi nomor meja saat checkout. Pesanan akan langsung kami siapkan dan antar ke meja Anda.'],
                ['q' => 'Apakah Nasya & Co. memiliki area outdoor / private dining?', 'a' => 'Ya, kami memiliki area outdoor dengan suasana taman dan private dining room untuk acara spesial. Silakan hubungi kami untuk detail lebih lanjut.'],
            ];
            foreach ($faqs as $faq):
            ?>
            <div class="accordion-item">
                <button class="accordion-header">
                    <span><?= $faq['q'] ?></span>
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="accordion-body">
                    <p><?= $faq['a'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============== CTA RESERVASI ============== -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-primary to-primary-dark p-10 md:p-16 text-white" data-aos="fade-up">
            <div class="relative z-10 max-w-2xl">
                <h2 class="text-3xl md:text-5xl font-semibold tracking-tight mb-4 leading-tight">
                    Rayakan momen spesial Anda<br>
                    <span class="italic font-normal opacity-90">bersama Nasya & Co..</span>
                </h2>
                <p class="opacity-80 mb-8 max-w-md">
                    Reservasi meja sekarang dan nikmati pengalaman bersantap yang tak terlupakan.
                </p>
                <a href="<?= BASE_URL ?>reservasi.php" class="inline-flex items-center gap-2 bg-white text-primary px-6 py-3 rounded-xl font-medium hover:bg-cream transition shadow-lg">
                    Reservasi Sekarang <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            <i class="fa-solid fa-utensils absolute -right-10 -bottom-10 text-white/10" style="font-size: 20rem;"></i>
        </div>
    </div>
</section>

<script>
    // Init Swiper
    new Swiper('.promo-swiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        autoplay: { delay: 5000, disableOnInteraction: false },
        pagination: { el: '.promo-swiper .swiper-pagination', clickable: true },
        breakpoints: {
            768: { slidesPerView: 2 },
            1024: { slidesPerView: 3 }
        }
    });

    new Swiper('.testi-swiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        autoplay: { delay: 4500, disableOnInteraction: false },
        pagination: { el: '.testi-swiper .swiper-pagination', clickable: true },
        breakpoints: {
            768: { slidesPerView: 2 },
            1024: { slidesPerView: 3 }
        }
    });
</script>

<?php include 'footer.php'; ?>
