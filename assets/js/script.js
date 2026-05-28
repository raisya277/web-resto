// =====================================================
// SCRIPT.JS - RESTAURANT WEBSITE
// =====================================================

// Inisialisasi AOS animation
document.addEventListener('DOMContentLoaded', function () {
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-out-cubic',
            offset: 60
        });
    }

    initNavbar();
    initAccordion();
    initCart();
    initMobileMenu();
});

// =====================================================
// NAVBAR - shadow on scroll
// =====================================================
function initNavbar() {
    const navbar = document.getElementById('navbar');
    if (!navbar) return;
    window.addEventListener('scroll', () => {
        if (window.scrollY > 20) {
            navbar.classList.add('shadow-md');
        } else {
            navbar.classList.remove('shadow-md');
        }
    });
}

// =====================================================
// MOBILE MENU
// =====================================================
function initMobileMenu() {
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    if (!btn || !menu) return;
    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
        const icon = btn.querySelector('i');
        if (icon) {
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        }
    });
}

// =====================================================
// ACCORDION (FAQ)
// =====================================================
function initAccordion() {
    document.querySelectorAll('.accordion-header').forEach(header => {
        header.addEventListener('click', () => {
            const item = header.parentElement;
            const isActive = item.classList.contains('active');
            document.querySelectorAll('.accordion-item').forEach(i => i.classList.remove('active'));
            if (!isActive) item.classList.add('active');
        });
    });
}

// =====================================================
// CART SYSTEM (localStorage)
// =====================================================
const CART_KEY = 'restaurant_cart';

function getCart() {
    try {
        return JSON.parse(localStorage.getItem(CART_KEY)) || [];
    } catch {
        return [];
    }
}

function saveCart(cart) {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
    updateCartBadge();
}

function addToCart(item) {
    const cart = getCart();
    const existing = cart.find(i => i.id === item.id && i.catatan === item.catatan);
    if (existing) {
        existing.jumlah += item.jumlah;
    } else {
        cart.push(item);
    }
    saveCart(cart);
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'success',
            title: 'Ditambahkan ke keranjang!',
            text: item.nama,
            timer: 1500,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    }
    renderCart();
}

function removeFromCart(index) {
    const cart = getCart();
    cart.splice(index, 1);
    saveCart(cart);
    renderCart();
}

function updateQty(index, qty) {
    const cart = getCart();
    if (qty < 1) {
        removeFromCart(index);
        return;
    }
    cart[index].jumlah = qty;
    saveCart(cart);
    renderCart();
}

function clearCart() {
    localStorage.removeItem(CART_KEY);
    updateCartBadge();
    renderCart();
}

function getCartTotal() {
    return getCart().reduce((sum, item) => sum + (item.harga * item.jumlah), 0);
}

function getCartCount() {
    return getCart().reduce((sum, item) => sum + item.jumlah, 0);
}

function updateCartBadge() {
    document.querySelectorAll('.cart-badge').forEach(el => {
        const count = getCartCount();
        el.textContent = count;
        el.style.display = count > 0 ? 'inline-flex' : 'none';
    });
}

function rupiah(n) {
    return 'Rp ' + Number(n).toLocaleString('id-ID');
}

function initCart() {
    updateCartBadge();
    renderCart();

    const openBtn = document.getElementById('cart-btn');
    const drawer = document.getElementById('cart-drawer');
    const backdrop = document.getElementById('cart-backdrop');
    const closeBtn = document.getElementById('cart-close');

    if (openBtn && drawer) {
        openBtn.addEventListener('click', (e) => {
            e.preventDefault();
            drawer.classList.add('active');
            backdrop && backdrop.classList.add('active');
            renderCart();
        });
    }
    if (closeBtn) closeBtn.addEventListener('click', () => closeCart());
    if (backdrop) backdrop.addEventListener('click', () => closeCart());
}

function closeCart() {
    document.getElementById('cart-drawer')?.classList.remove('active');
    document.getElementById('cart-backdrop')?.classList.remove('active');
}

function renderCart() {
    const container = document.getElementById('cart-items');
    const totalEl = document.getElementById('cart-total');
    const emptyEl = document.getElementById('cart-empty');
    if (!container) return;

    const cart = getCart();

    if (cart.length === 0) {
        container.innerHTML = '';
        if (emptyEl) emptyEl.style.display = 'block';
        if (totalEl) totalEl.textContent = rupiah(0);
        return;
    }

    if (emptyEl) emptyEl.style.display = 'none';
    container.innerHTML = cart.map((item, i) => `
        <div class="flex gap-3 p-3 border border-gray-200 rounded-xl mb-3">
            <div class="w-16 h-16 rounded-lg bg-[#F6ECDD] flex items-center justify-center flex-shrink-0 overflow-hidden">
                ${item.gambar
                    ? `<img src="${(window.BASE_URL||'/')}assets/uploads/${item.gambar}" class="w-full h-full object-cover" alt="">`
                    : `<i class="fa-solid fa-utensils text-[#050D98] opacity-40"></i>`}
            </div>
            <div class="flex-1 min-w-0">
                <h4 class="font-medium text-sm truncate">${item.nama}</h4>
                <p class="text-xs text-gray-500 mt-0.5">${rupiah(item.harga)}</p>
                ${item.catatan ? `<p class="text-xs text-gray-400 italic mt-1 truncate">"${item.catatan}"</p>` : ''}
                <div class="flex items-center gap-2 mt-2">
                    <button onclick="updateQty(${i}, ${item.jumlah - 1})" class="w-7 h-7 rounded-md border border-gray-200 hover:border-[#050D98] hover:text-[#050D98] flex items-center justify-center text-sm transition">−</button>
                    <span class="text-sm font-medium w-6 text-center">${item.jumlah}</span>
                    <button onclick="updateQty(${i}, ${item.jumlah + 1})" class="w-7 h-7 rounded-md border border-gray-200 hover:border-[#050D98] hover:text-[#050D98] flex items-center justify-center text-sm transition">+</button>
                    <button onclick="removeFromCart(${i})" class="ml-auto text-red-500 hover:text-red-700 text-sm" title="Hapus">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>
                </div>
            </div>
        </div>
    `).join('');

    if (totalEl) totalEl.textContent = rupiah(getCartTotal());
}

// =====================================================
// MODAL DETAIL MENU
// =====================================================
function openMenuDetail(menu) {
    const modal = document.getElementById('menu-modal');
    const body = document.getElementById('menu-modal-body');
    if (!modal || !body) return;

    body.innerHTML = `
        <div class="relative">
            <div class="aspect-[16/10] bg-gradient-to-br from-[#F6ECDD] to-[#BAD7F3] flex items-center justify-center overflow-hidden">
                ${menu.gambar
                    ? `<img src="${(window.BASE_URL||'/')}assets/uploads/${menu.gambar}" class="w-full h-full object-cover" alt="${menu.nama}">`
                    : `<i class="fa-solid fa-utensils text-[#050D98] text-7xl opacity-30"></i>`}
            </div>
            <button onclick="closeMenuModal()" class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur shadow flex items-center justify-center hover:bg-white transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="p-6">
            <div class="flex items-start justify-between gap-4 mb-2">
                <h2 class="text-2xl font-semibold">${menu.nama}</h2>
                ${menu.badge ? `<span class="badge badge-${menu.badge.toLowerCase()}">${menu.badge}</span>` : ''}
            </div>
            <p class="text-2xl font-semibold text-[#050D98] mb-4">${rupiah(menu.harga)}</p>
            <p class="text-gray-600 text-sm leading-relaxed mb-5">${menu.deskripsi || ''}</p>

            ${menu.kategori === 'Makanan' ? `
            <div class="mb-4">
                <label class="label-modern">Level Pedas</label>
                <div class="flex gap-2" id="spicy-level">
                    ${['Tidak Pedas', 'Sedang', 'Pedas', 'Extra Pedas'].map((s, i) => `
                        <button type="button" data-level="${s}" class="spicy-btn flex-1 py-2 px-3 rounded-lg border border-gray-200 text-xs font-medium hover:border-[#050D98] hover:text-[#050D98] transition ${i === 0 ? 'active-spicy' : ''}">${s}</button>
                    `).join('')}
                </div>
            </div>
            <div class="mb-4">
                <label class="label-modern">Tambahan Topping</label>
                <div class="space-y-2">
                    ${['Telur (+Rp 8.000)', 'Keju (+Rp 12.000)', 'Daging Extra (+Rp 20.000)'].map(t => `
                        <label class="flex items-center gap-2 p-2 rounded-lg border border-gray-200 hover:border-[#050D98] cursor-pointer transition">
                            <input type="checkbox" class="topping-cb accent-[#050D98]" value="${t}">
                            <span class="text-sm">${t}</span>
                        </label>
                    `).join('')}
                </div>
            </div>
            ` : ''}

            <div class="mb-5">
                <label class="label-modern">Catatan Pesanan</label>
                <textarea id="menu-note" class="input-modern" rows="2" placeholder="Tambahkan catatan khusus..."></textarea>
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center border border-gray-200 rounded-xl">
                    <button type="button" onclick="changeQty(-1)" class="w-10 h-11 hover:bg-gray-50 rounded-l-xl transition">−</button>
                    <span id="modal-qty" class="w-10 text-center font-medium">1</span>
                    <button type="button" onclick="changeQty(1)" class="w-10 h-11 hover:bg-gray-50 rounded-r-xl transition">+</button>
                </div>
                <button onclick="addMenuToCart(${menu.id}, '${menu.nama.replace(/'/g, "\\'")}', ${menu.harga}, '${menu.gambar || ''}')" class="btn-primary flex-1 justify-center">
                    <i class="fa-solid fa-cart-plus"></i> Tambah ke Keranjang
                </button>
            </div>
        </div>
    `;

    // Spicy button click
    body.querySelectorAll('.spicy-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            body.querySelectorAll('.spicy-btn').forEach(b => {
                b.classList.remove('active-spicy', 'bg-[#050D98]', 'text-white', 'border-[#050D98]');
            });
            btn.classList.add('active-spicy', 'bg-[#050D98]', 'text-white', 'border-[#050D98]');
        });
    });
    // Default selected style
    const firstSpicy = body.querySelector('.spicy-btn.active-spicy');
    if (firstSpicy) firstSpicy.classList.add('bg-[#050D98]', 'text-white', 'border-[#050D98]');

    modal.classList.add('active');
}

function closeMenuModal() {
    document.getElementById('menu-modal')?.classList.remove('active');
}

function changeQty(delta) {
    const qtyEl = document.getElementById('modal-qty');
    if (!qtyEl) return;
    let qty = parseInt(qtyEl.textContent) + delta;
    if (qty < 1) qty = 1;
    qtyEl.textContent = qty;
}

function addMenuToCart(id, nama, harga, gambar) {
    const qty = parseInt(document.getElementById('modal-qty').textContent) || 1;
    const note = document.getElementById('menu-note')?.value || '';
    const spicy = document.querySelector('.spicy-btn.active-spicy')?.dataset.level || '';
    const toppings = Array.from(document.querySelectorAll('.topping-cb:checked')).map(cb => cb.value);

    let catatan = '';
    if (spicy && spicy !== 'Tidak Pedas') catatan += `[${spicy}] `;
    if (toppings.length) catatan += `+ ${toppings.join(', ')} `;
    if (note) catatan += note;

    addToCart({
        id, nama, harga, gambar,
        jumlah: qty,
        catatan: catatan.trim()
    });
    closeMenuModal();
}
