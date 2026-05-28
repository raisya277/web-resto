# 🍽️ Nasya & Co. — Website Restoran Premium

Website restoran modern & premium berbasis **PHP Native + MySQL** dengan konsep **dine-in** (pemesanan langsung di restoran dengan nomor meja).

UI terinspirasi shadcn/ui menggunakan Tailwind CSS dengan kombinasi warna cream lembut & royal blue.

---

## 🎨 Palette Warna

| Warna          | Hex        | Penggunaan            |
|----------------|------------|------------------------|
| **Cream**      | `#F6ECDD`  | Background sekunder, surface |
| **Biru Tua**   | `#050D98`  | Primary, CTA, accent  |
| **Biru Muda**  | `#BAD7F3`  | Highlight, hover, soft accent |

Memberi kesan **premium, clean, dan modern**.

---

## ✨ Fitur Utama

### 👤 Pengguna / Customer
- Landing page premium dengan hero, promo carousel, menu populer, tentang, testimoni, FAQ
- Halaman menu dengan filter kategori (Semua, Makanan, Minuman, Dessert) + pencarian
- Modal detail menu dengan pilihan level pedas, topping tambahan, catatan, dan jumlah
- **Keranjang belanja (Cart)** berbasis `localStorage` dengan drawer slide-in **dan menampilkan gambar tiap menu**
- **Checkout dine-in dengan input Nomor Meja** + nama pemesan + metode pembayaran
- Form reservasi meja dengan validasi tanggal & jam
- Sistem login / register / logout user dengan password hashing

### 🛠️ Admin
- Dashboard dengan statistik (Total Menu, Pesanan, Pending Reservasi, Revenue)
- **CRUD penuh menu** (Tambah, Edit, Hapus) + upload gambar
- Filter menu per kategori
- **Manajemen pesanan** dengan status: Pending → Diproses → Disajikan → Selesai (atau Dibatalkan)
- Detail pesanan menampilkan **gambar menu, nomor meja, catatan dapur**
- Manajemen reservasi dengan status Pending → Dikonfirmasi → Selesai

### 🔒 Keamanan
- Prepared Statement MySQLi di seluruh query
- Password hashing (`password_hash` + `password_verify`)
- Validasi form server-side
- Validasi upload file (jenis, ukuran max 2MB)
- Session protection untuk admin & user

---

## 📁 Struktur Database

Database: **`resto`**

| Tabel         | Fungsi                                       |
|---------------|----------------------------------------------|
| `users`       | Akun customer                                |
| `admin`       | Akun admin restoran                          |
| `menu`        | Daftar menu makanan/minuman/dessert          |
| `orders`      | Pesanan dine-in (dengan `nomor_meja`)        |
| `order_items` | Detail item per pesanan (termasuk `gambar`)  |
| `reservasi`   | Reservasi meja                               |

---

## 🚀 Instalasi di Localhost (XAMPP)

### 1. Persiapan
- Install **XAMPP** (atau Laragon / WAMP)
- Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel

### 2. Copy Project
Salin folder `nasya-co` ke `htdocs/` XAMPP:
- Windows: `C:\xampp\htdocs\nasya-co\`
- macOS: `/Applications/XAMPP/htdocs/nasya-co/`
- Linux: `/opt/lampp/htdocs/nasya-co/`

### 3. Import Database via phpMyAdmin

1. Buka `http://localhost/phpmyadmin/`
2. Klik tab **Import** di menu atas (tanpa buat database manual — SQL sudah `CREATE DATABASE`)
3. Pilih file `database/resto.sql` → klik **Go / Import**
4. Database `resto` akan otomatis dibuat beserta 6 tabel dan data sample

> Atau buat manual: tab **New** → buat database `resto` (collation `utf8mb4_general_ci`) → pilih → tab **Import** → pilih `database/resto.sql`.

### 4. Konfigurasi Koneksi

File `config/koneksi.php` sudah disetel default untuk XAMPP:

```php
$host     = 'localhost';
$username = 'root';
$password = '';
$database = 'resto';
define('BASE_URL', '/nasya-co/');
```

Ubah jika kredensial MySQL Anda berbeda.

### 5. Jalankan Website

- **Website Customer:** `http://localhost/nasya-co/`
- **Login Admin:**     `http://localhost/nasya-co/admin/login.php`

### 🔑 Kredensial Default Admin

```
Username : admin
Password : admin123
```

---

## 🌐 Upload ke InfinityFree

1. **Daftar** di [https://infinityfree.net/](https://infinityfree.net/) dan buat akun hosting baru
2. **Buat Database** via Control Panel → MySQL Databases — catat: DB Host, Name, User, Password
3. **Edit `config/koneksi.php`** sesuai info hosting:

```php
$host     = 'sql100.infinityfree.com';      // sesuai info hosting
$username = 'if0_xxxxxxx';
$password = 'password_database_kamu';
$database = 'if0_xxxxxxx_resto';
define('BASE_URL', '/');                    // kalau upload ke root domain
```

4. **Import SQL** via phpMyAdmin InfinityFree → upload `database/resto.sql`
5. **Upload file** seluruh folder `nasya-co/` ke `htdocs/` via File Manager / FTP
6. Pastikan permission folder `assets/uploads/` adalah **755** atau **777**
7. Buka domain InfinityFree → selesai!

---

## 🎯 Konsep Flow Pesanan

1. Customer browse menu di website
2. Customer pilih menu → modal detail → atur quantity, level pedas, topping, catatan
3. Item masuk **cart drawer** (lengkap dengan gambar)
4. Lanjut ke **checkout**:
   - Isi **Nomor Meja** (cth: 12, A5, VIP-1)
   - Isi nama pemesan
   - Pilih metode pembayaran (Tunai/Transfer/QRIS/Kartu)
   - Beri catatan untuk dapur (opsional)
5. Konfirmasi → pesanan masuk ke admin
6. Admin update status: **Pending → Diproses → Disajikan → Selesai**
7. Pembayaran diselesaikan di kasir

---

## 📜 Lisensi

Project ini dibuat untuk keperluan pembelajaran. Bebas dimodifikasi dan dikembangkan lebih lanjut.

---

**Selamat membuka restoran Nasya & Co.! 🍴**
