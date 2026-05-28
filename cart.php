<?php
$page_title = "Keranjang";
include 'header.php';
?>

<section class="py-12 md:py-16 bg-white min-h-[60vh]">
    <div class="max-w-4xl mx-auto px-5 lg:px-8">
        <div class="mb-8">
            <span class="section-tag">Keranjang</span>
            <h1 class="text-3xl md:text-4xl font-semibold tracking-tight">Pesanan Anda</h1>
        </div>

        <div id="cart-page-content"></div>
    </div>
</section>

<script>
    function renderCartPage() {
        const container = document.getElementById('cart-page-content');
        const cart = getCart();

        if (cart.length === 0) {
            container.innerHTML = `
                <div class="text-center py-16 bg-cream/40 rounded-2xl border border-gray-100">
                    <div class="inline-flex w-20 h-20 rounded-full bg-white items-center justify-center text-primary mb-4 shadow-sm">
                        <i class="fa-solid fa-bag-shopping text-2xl opacity-60"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-1">Keranjang Anda kosong</h3>
                    <p class="text-sm text-gray-500 mb-6">Yuk mulai pilih hidangan favorit Anda</p>
                    <a href="<?= BASE_URL ?>menu.php" class="btn-primary">
                        Lihat Menu <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            `;
            return;
        }

        const total = cart.reduce((s, i) => s + (i.harga * i.jumlah), 0);

        container.innerHTML = `
            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-3">
                    ${cart.map((item, i) => `
                        <div class="flex gap-4 p-4 border border-gray-200 rounded-2xl bg-white hover:border-primary/40 transition">
                            <div class="w-24 h-24 rounded-xl bg-gradient-to-br from-cream to-primary-light flex items-center justify-center flex-shrink-0 overflow-hidden border border-gray-100">
                                ${item.gambar
                                    ? `<img src="<?= BASE_URL ?>assets/uploads/${item.gambar}" class="w-full h-full object-cover" alt="${item.nama}">`
                                    : `<i class="fa-solid fa-utensils text-primary opacity-40 text-2xl"></i>`}
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-semibold text-ink">${item.nama}</h4>
                                <p class="text-sm text-primary font-medium mt-1">${rupiah(item.harga)}</p>
                                ${item.catatan ? `<p class="text-xs text-gray-500 italic mt-1 truncate">"${item.catatan}"</p>` : ''}
                                <div class="flex items-center justify-between mt-3">
                                    <div class="flex items-center border border-gray-200 rounded-lg">
                                        <button onclick="updateQty(${i}, ${item.jumlah - 1}); renderCartPage()" class="w-8 h-8 hover:bg-gray-50 transition">−</button>
                                        <span class="w-8 text-center text-sm font-medium">${item.jumlah}</span>
                                        <button onclick="updateQty(${i}, ${item.jumlah + 1}); renderCartPage()" class="w-8 h-8 hover:bg-gray-50 transition">+</button>
                                    </div>
                                    <button onclick="removeFromCart(${i}); renderCartPage()" class="text-red-500 hover:text-red-700 text-sm">
                                        <i class="fa-regular fa-trash-can"></i> Hapus
                                    </button>
                                </div>
                            </div>
                            <div class="text-right hidden sm:block">
                                <div class="text-xs text-gray-400">Subtotal</div>
                                <div class="font-semibold mt-1">${rupiah(item.harga * item.jumlah)}</div>
                            </div>
                        </div>
                    `).join('')}
                </div>

                <div class="lg:col-span-1">
                    <div class="sticky top-24 bg-cream/40 border border-gray-200 rounded-2xl p-6">
                        <h3 class="font-semibold mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-receipt text-primary"></i> Ringkasan Pesanan
                        </h3>
                        <div class="space-y-2 text-sm pb-4 border-b border-gray-200">
                            <div class="flex justify-between"><span class="text-gray-500">Subtotal</span><span>${rupiah(total)}</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">Biaya Layanan</span><span class="text-green-600">Gratis</span></div>
                        </div>
                        <div class="flex justify-between items-center pt-4 mb-5">
                            <span class="font-semibold">Total</span>
                            <span class="text-xl font-bold text-primary">${rupiah(total)}</span>
                        </div>
                        <div class="bg-primary-light/40 border border-primary/20 rounded-xl p-3 mb-4 text-xs text-primary/80">
                            <i class="fa-solid fa-chair mr-1"></i> Pesanan akan diantar ke meja setelah checkout
                        </div>
                        <a href="<?= BASE_URL ?>checkout.php" class="btn-primary w-full justify-center">
                            Lanjut ke Checkout <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="<?= BASE_URL ?>menu.php" class="btn-outline w-full justify-center mt-2 text-sm">
                            Tambah Menu Lain
                        </a>
                    </div>
                </div>
            </div>
        `;
    }
    document.addEventListener('DOMContentLoaded', renderCartPage);
</script>

<?php include 'footer.php'; ?>
