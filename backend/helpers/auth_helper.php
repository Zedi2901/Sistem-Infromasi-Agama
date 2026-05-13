<?php
// backend/helpers/auth_helper.php
if (session_status() === PHP_SESSION_NONE) session_start();

function cek_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . base_url('frontend/auth/login.php'));
        exit;
    }
}

function user() {
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'username' => $_SESSION['username'] ?? null,
        'nama' => $_SESSION['nama_lengkap'] ?? null,
        'role' => $_SESSION['role'] ?? null,
    ];
}
