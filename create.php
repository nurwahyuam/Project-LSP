<?php
/**
 * File     : create.php
 * Fungsi   : Halaman form tambah pegawai baru.
 *            Menangani GET (tampilkan form) dan POST (simpan data).
 */

session_start();
require_once __DIR__ . '/app/controllers/PegawaiController.php';

$controller = new PegawaiController();

// Routing berdasarkan HTTP Method
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // POST: Proses penyimpanan data dari form
    $controller->store();
} else {
    // GET: Tampilkan form kosong
    $controller->create();
}
