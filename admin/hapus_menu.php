<?php
require_once '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    redirect(BASE_URL . 'admin/login.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'ID menu tidak valid.'];
    redirect(BASE_URL . 'admin/dashboard.php');
}

// Get menu to find image
$stmt = $koneksi->prepare("SELECT gambar FROM menu WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$menu = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$menu) {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Menu tidak ditemukan.'];
    redirect(BASE_URL . 'admin/dashboard.php');
}

// Delete image file if exists
if (!empty($menu['gambar'])) {
    $img_path = __DIR__ . '/../assets/uploads/' . $menu['gambar'];
    if (file_exists($img_path)) {
        @unlink($img_path);
    }
}

// Delete row
$stmt = $koneksi->prepare("DELETE FROM menu WHERE id = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Menu berhasil dihapus.'];
} else {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Gagal menghapus menu: ' . $koneksi->error];
}
$stmt->close();

redirect(BASE_URL . 'admin/dashboard.php');
