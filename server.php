<?php
header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Metode request harus POST!';
    exit;
}

// Tangkap data "nama" dari POST
$nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';

// Validasi: input tidak boleh kosong
if ($nama === '') {
    http_response_code(400);
    echo 'Input nama tidak boleh kosong!';
    exit;
}

// Response teks (di-escape agar aman dari XSS)
echo 'Halo, ' . htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') . '! Selamat datang di AJAX!';
