<?php
// Koneksi database dan fungsi bantu yang dipakai semua halaman
session_start();

$db = new PDO('mysql:host=localhost;dbname=pengaduan_sarana;charset=utf8mb4', 'lapor', 'lapor123', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

// Mencegah XSS saat menampilkan data
function e($teks) { return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8'); }

function query($sql, $param = []) {
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute($param);
    return $stmt;
}

function wajibLogin($peran) {
    if (($_SESSION['peran'] ?? '') !== $peran) { header('Location: login.php'); exit; }
}

// Token CSRF agar form tidak bisa dikirim dari situs lain
function token() { return $_SESSION['token'] ??= bin2hex(random_bytes(16)); }
function inputToken() { return '<input type="hidden" name="token" value="' . token() . '">'; }
function cekToken() {
    if (!hash_equals(token(), $_POST['token'] ?? '')) { http_response_code(403); exit('Sesi tidak valid, muat ulang halaman.'); }
}

function kepala($judul, $menu = []) {
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<title>' . e($judul) . '</title><link rel="stylesheet" href="style.css"></head><body>'
       . '<header><strong>Lapor Sarana Sekolah</strong><nav>';
    foreach ($menu as $url => $label) echo '<a href="' . e($url) . '">' . e($label) . '</a>';
    echo '</nav></header><main><h1>' . e($judul) . '</h1>';
}
function kaki() { echo '</main></body></html>'; }
