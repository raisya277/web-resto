<!-- ============== CART DRAWER ============== -->
<div id="cart-backdrop" class="cart-backdrop"></div>
<div id="cart-drawer" class="cart-drawer">
    <div class="flex items-center justify-between p-5 border-b border-gray-100">
        <h3 class="text-lg font-semibold">Keranjang Anda</h3>
        <button id="cart-close" class="w-9 h-9 rounded-lg hover:bg-gray-100 flex items-center justify-center transition">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <div class="flex-1 overflow-y-auto p-5">
        <div id="cart-empty" class="text-center py-12 text-gray-400">
            <i class="fa-solid fa-bag-shopping text-4xl mb-3 opacity-50"></i>
            <p class="text-sm">Keranjang Anda kosong</p>
            <a href="<?= BASE_URL ?>menu.php" class="inline-block mt-4 text-primary text-sm font-medium hover:underline">Mulai pesan →</a>
        </div>
        <div id="cart-items"></div>
    </div>
    <div class="border-t border-gray-100 p-5 space-y-3">
        <div class="flex justify-between items-center">
            <span class="text-sm text-gray-500">Total</span>
            <span id="cart-total" class="text-xl font-semibold text-primary">Rp 0</span>
        </div>
        <a href="<?= BASE_URL ?>checkout.php" class="btn-primary w-full justify-center">
            Checkout <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</div>

<!-- ============== MENU DETAIL MODAL ============== -->
<div id="menu-modal" class="modal-overlay">
    <div class="modal-content" id="menu-modal-body"></div>
</div>

<!-- ============== FOOTER ============== -->
<footer class="footer-gradient mt-20">
    <div class="max-w-7xl mx-auto px-5 lg:px-8 pt-16 pb-8">
        <div class="grid md:grid-cols-4 gap-10 mb-12">
            <div>
                <a href="<?= BASE_URL ?>index.php" class="flex items-center gap-2.5 mb-4">
                    <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-white">
                        <i class="fa-solid fa-utensils text-sm"></i>
                    </div>
                    <span class="font-semibold text-lg tracking-tight">Nasya & Co.</span>
                </a>
                <p class="text-sm text-gray-500 leading-relaxed">
                    Pengalaman bersantap premium dengan cita rasa modern yang memadukan tradisi & inovasi.
                </p>
                <div class="flex gap-2 mt-4">
                    <a href="#" class="w-9 h-9 rounded-lg border border-gray-200 hover:border-primary hover:text-primary flex items-center justify-center transition">
                        <i class="fa-brands fa-instagram text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-lg border border-gray-200 hover:border-primary hover:text-primary flex items-center justify-center transition">
                        <i class="fa-brands fa-facebook text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-lg border border-gray-200 hover:border-primary hover:text-primary flex items-center justify-center transition">
                        <i class="fa-brands fa-x-twitter text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-lg border border-gray-200 hover:border-primary hover:text-primary flex items-center justify-center transition">
                        <i class="fa-brands fa-tiktok text-sm"></i>
                    </a>
                </div>
            </div>

            <div>
                <h4 class="font-semibold mb-4 text-sm">Navigasi</h4>
                <ul class="space-y-2.5 text-sm text-gray-500">
                    <li><a href="<?= BASE_URL ?>index.php" class="hover:text-primary transition">Beranda</a></li>
                    <li><a href="<?= BASE_URL ?>menu.php" class="hover:text-primary transition">Menu</a></li>
                    <li><a href="<?= BASE_URL ?>reservasi.php" class="hover:text-primary transition">Reservasi</a></li>
                    <li><a href="<?= BASE_URL ?>index.php#faq" class="hover:text-primary transition">FAQ</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-semibold mb-4 text-sm">Jam Buka</h4>
                <ul class="space-y-2.5 text-sm text-gray-500">
                    <li class="flex justify-between"><span>Sen — Jum</span><span>10:00 — 22:00</span></li>
                    <li class="flex justify-between"><span>Sabtu</span><span>10:00 — 23:00</span></li>
                    <li class="flex justify-between"><span>Minggu</span><span>11:00 — 22:00</span></li>
                </ul>
            </div>

            <div>
                <h4 class="font-semibold mb-4 text-sm">Kontak</h4>
                <ul class="space-y-2.5 text-sm text-gray-500">
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-location-dot text-primary mt-1 text-xs"></i>
                        <span>Jl. Slamet Riyadi No. 123,<br>Surakarta, Jawa Tengah</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-phone text-primary text-xs"></i>
                        <span>+62 271 123 456</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-envelope text-primary text-xs"></i>
                        <span>NasyaCo@gmail.com</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-200 pt-6 flex flex-col md:flex-row justify-between items-center gap-3">
            <p class="text-xs text-gray-400">© <?= date('Y') ?> Nasya & Co.. All rights reserved.</p>
            <p class="text-xs text-gray-400">Dibuat dengan di </p>
        </div>
    </div>
</footer>

<!-- ============== SCRIPTS ============== -->
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="<?= BASE_URL ?>assets/js/script.js"></script>
</body>
</html>
