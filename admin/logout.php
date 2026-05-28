<?php
require_once '../config/koneksi.php';

// Clear admin session keys, keep others intact if any
unset($_SESSION['admin_id'], $_SESSION['admin_nama'], $_SESSION['admin_username']);

// If no other session data, destroy entire session
if (empty($_SESSION)) {
    session_unset();
    session_destroy();
}

redirect(BASE_URL . 'admin/login.php');
