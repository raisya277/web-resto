<?php
// =====================================================
// KONEKSI DATABASE MYSQL — Nasya & Co.
// =====================================================

$host       = 'localhost';
$username   = 'root';      // Default XAMPP: root
$password   = 'Kejumanis01';          // Default XAMPP: kosong
$database   = 'resto';

// Koneksi MySQLi
$koneksi = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($koneksi->connect_error) {
    die('Koneksi database gagal: ' . $koneksi->connect_error);
}

// Set charset UTF-8
$koneksi->set_charset("utf8mb4");

// Mulai session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =====================================================
// HELPER: Format Rupiah
// =====================================================
function rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// =====================================================
// HELPER: Sanitize input
// =====================================================
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// =====================================================
// HELPER: Redirect
// =====================================================
function redirect($url) {
    header("Location: $url");
    exit;
}

// =====================================================
// HELPER: Base URL (sesuaikan dengan folder project)
// =====================================================
define('BASE_URL', '/nasya-co/');
