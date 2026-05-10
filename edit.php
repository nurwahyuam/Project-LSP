<?php
/**
 * File     : edit.php
 * Fungsi   : Halaman form edit pegawai.
 *            Memerlukan parameter ?id=N di URL.
 *            Menangani GET (tampilkan form berisi data lama) dan
 *            POST (proses update ke database).
 */

session_start();
require_once __DIR__ . '/app/controllers/PegawaiController.php';

$controller = new PegawaiController();

// Ambil dan validasi ID dari query string
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    // ID tidak valid: redirect ke halaman daftar
    header('Location: index.php');
    exit;
}

// Routing berdasarkan HTTP Method
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
} else {
    $controller->edit($id);
}
